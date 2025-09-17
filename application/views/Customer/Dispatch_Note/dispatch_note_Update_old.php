<!-- Content Wrapper. Contains page content MG -->
<style>

    #aa{
        background-color: pink;
        width: 100px;
        margin-left: 0px;
        color: black;
        text-align: left;
        font-weight: bold;
        padding: 4px;
        /*text-transform: uppercase;*/
        font-family: Verdana, Arial, Helvetica, sans-serif;
        font-size: xx-small;
    }
    #space{
        width:3px;
    }
</style>
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-briefcase"></i>
        Dispatch Note
            <!--<small>it all starts here</small>-->
        </h1>
    </section>


    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <!--<div class="box">-->
        <div class="box-header with-border">
            <h5 class=" box-title col-sm-11">
                <?php
                $success_msg = $this->session->flashdata('success_msg');
                if (!empty($success_msg)) {
                    ?>
                    <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                        <i class="fa fa-thumbs-o-up fa-fw"></i>
                        <?php echo $this->session->flashdata('success_msg'); ?>
                    </div>
                    <?php
                    $this->session->set_flashdata("success_msg", "");
                }
                ?>
                <?php
                $error_msg = $this->session->flashdata('error_msg');
                if (!empty($error_msg)) {
                    ?>
                    <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                        <i class="fa fa-thumbs-o-down fa-fw"></i>
                        <?php echo $this->session->flashdata('error_msg'); ?>
                    </div>
                    <?php
                    $this->session->set_flashdata("error_msg", "");
                }
                ?>
<!--<i class="fa  fa-map-marker fa-fw"></i> Area List-->
                <br>
            </h5>
            <!--                <div class="box-tools pull-right">
                                <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                            </div>-->
        </div>
        <div class="box-body well">
            <!--***********************Start creating your amazing application!**********************-->
            <form id="Purches_requsisition" class="form-horizontal " action="<?php echo base_url('customer_controll/dispatch_note_controll/submitForm'); ?>" method="post" onsubmit="return checkEmptyFielss();">
                <div class="modal fade" data-backdrop="static"  id="update_comferm">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header" style="background-color: #F7CF07">
                            <button type="button" class="close" data-dismiss="modal" hidden="" aria-hidden="false">×</button>
                            <h4 class="modal-title">Recording transaction!</h4>
                        </div>
                        <div class="modal-body ">
                            <center>   <p>You have changed the transaction. Do you want to record your changes?</p></center>
                        </div>
                        <div class="modal-footer">
                            <div class="btn-toolbar ">
                                <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                                <!--<button type="submit" id="update" name="update" value="update" class="btn btn-primary" >Yes</button>-->
                                <button type="button" class="btn btn-danger pull-right" data-dismiss="modal" >No</button>
                                <button type="button" name="remove" value="remove"  onclick="$('#approveModall').modal('show');" class="btn btn-danger pull-right "  >Delete</button>

                                <button type="submit" id="update" name="update" value="update" class="btn btn-primary pull-right"  >Yes</button>
                             </div>
                        </div>
                    </div><!-- /.modal-content -->
                </div><!-- /.modal-dialog -->
            </div>
                <div class="box box-primary col-sm-10 well">
                    <input type="hidden" value="dispatch_note"  name="format" id="format" >
                    <div class="box-header with-border well" >
                        <!--<h3 class="box-title"></h3><h3 class="box-title"><i class="fa fa-pencil-square-o fa-fw"></i> Form</h3>-->
                        <div class="">
                            <!--<div class="row" style="position:fixed;bottom:0px ;background: #193048 ;height:2%;  width: 100%;box-sizing: border-box;display: table;table-layout: fixed">-->
                            <div class="col-sm-12 row">
                                <!--<div class="col-sm-4">-->
                                
                                <!--<div class="col-sm-3">-->
                                <div class="col-sm-2">
<!--                                    <i class="fa fa-briefcase fa-2x-btn-primary"></i><a href="url">&nbsp;Load Job Order</a>-->
                                    <button data-toggle="modal" data-target="#jobOrder" type="button" onclick="loadJobOrders();" id="loadJobOrder" name="loadJobOrder" class="btn btn-sm bg-gray" onclick="return false;"><i class="fa fa-briefcase"></i> Load Invoice</button>

                                </div>

                                <!--                            </div>
                                                            <div class="col-sm-6  row">-->

                                <!--<div class="col-sm-3 row ">-->  
                                <div class="col-sm-2 row ">  
<!--                                    <div class="form-group-sm row">
                                        <label for="Fac" class="col-sm-6 control-label">Cancel&nbsp;</label>  

                                        <div class="col-sm-6 ">
                                            <input type="checkbox" disabled="" value="chk"  name="Close" id="Close" >  
                                        </div>
                                    </div>-->
                                </div>

                                <!--<div class="col-sm-3 row" >-->
                                <!--                                <div class="col-sm-2 row" >
                                                                    <div class="form-group-sm row">
                                                                        <label for="Fac" class="col-sm-6 control-label">Go To &nbsp;</label>
                                                                        <div class="col-sm-6 row">
                                                                            <input type="text" class="form-control " name="fax" id="name" >    
                                                                        </div>
                                                                    </div>
                                                                </div>-->

                                <div class="col-sm-1">

                                </div>
                                <div class="col-sm-3 row pull-right">
                                    <div class="form-group-sm">
                                        <label for="transFerTo" class="col-sm-6 control-label">Transfer To&nbsp;</label>
                                        <div class="col-sm-6">
                                            <select name="transFerTo"  id="transFerTo" class="form-control pull-right">
                                                <option ></option>                                            
                                                <option value="po">Sales Return</option>                                            
                                            </select>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <!--====================-->
                    </div><!-- /.box-header -->
                    <!-- form start -->    
                    <div class="col-sm-12">
                        <div class="col-sm-3 row">
                            <div class="form-group-sm col-sm-12 ">
                                <label for="venName" class=" control-label">Customer Name&nbsp;<span style="color:red;" >*</span>  </label>
                                <!--<div class="col-sm-8  ">-->
                                <select name="venName"  id="venName" required="" class="form-control "  onchange="addNewVender()" >
                                    <option></option>    
                                    <option value="AddNew">Add New</option> 
                                    <?php
                                    foreach ($customerList as $list) {
                                        ?>
                                        <option  value="<?php echo $list->customer; ?>"<?php
                                        if ($get_invoice1_header[0]->cusName == $list->customer) {
                                            echo 'selected';
                                        }
                                        ?>><?php echo $list->customer; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('venName'); ?>
                                <!--</div>-->
                            </div>
                            <div class="form-group-sm col-sm-12">
                                <label for="add" class="control-label">
                                    Address &nbsp;
                                </label>
                                <!--<div class="col-sm-8">-->
                                <textarea id="address" name="address" class="form-control" placeholder="address"  ><?php echo $get_invoice1_header[0]->Address; ?></textarea>
                                <?php // echo form_error('address');   ?>
                                <!--</div>-->
                            </div> 

                        </div>
                        <div class="col-sm-3  ">
                            <div class="<?php if($cusHList[0]->class=="1"){ ?>form-group-sm col-sm-12 row <?php }else{?> hidden<?php }?>">
                                <label for="clz" class=" control-label"><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <select name="class"  id="class" class="form-control" onchange="addNewClass()">
                                    <option></option>
                                    <option>Add New</option>
                                    <?php
                                    foreach ($classList as $clases) {
                                        ?>

                                        <option value="<?php echo $clases->className; ?>"<?php
                                        if ($get_invoice1_header[0]->class == $clases->className) {
                                            echo 'selected';
                                        }
                                        ?>><?php echo $clases->className; ?></option>                                            

                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('class'); ?>

                            </div>
                            <div class="form-group-sm row col-sm-12">
                                <label for="deliverDestination" class="control-label">
                                    Delivery Destination&nbsp;
                                </label>
                                <!--<div class="col-sm-8">-->
                                <textarea id="deliverDestination" name="deliverDestination" class="form-control" placeholder="deliver destination"  ><?php echo $get_invoice2_mid[0]->del_destination; ?></textarea>

                            </div> 

                        </div>
                        <div class="col-sm-2 ">                                
                        </div>
                        <div class="col-sm-4 pull-right ">   
                            <div class="col-sm-6 "> 
                                <!--                                <div class="form-group-sm col-sm-12  ">
                                                                    <label for="_date" class=" control-label"> Date &nbsp;<span style="color:red;" >*</span></label>
                                                                    <div class="col-sm-8 ">
                                                                    <div class=" input-group">
                                                                        <input type="text" class="form-control date-picker" data-date-format="yyyy-mm-dd"  name="date" id="date" placeholder="">
                                
                                                                    </div>
                                <?php echo form_error('date'); ?>                               
                                                                </div>    -->
                            </div>
                            <div class="col-sm-6 pull-right "> 
                                <div class="form-group-sm col-sm-12   ">
                                    <label for="serialno" class=" control-label"> Serial No&nbsp;<span style="color:red;" >*</span></label>
                                    <!--<div class="col-sm-8 ">-->
                                    <div class=" input-group">
                                        <input type="text" readonly="" class="form-control "style="text-align: right" value="<?php echo $get_invoice1_header[0]->serialNo; ?>"  name="serialno" id="serialno" placeholder="">

                                    </div>
                                    <?php echo form_error('serialno'); ?>
                                    <!--</div>-->
                                </div>
                                <div class="form-group-sm col-sm-12  ">
                                    <label for="date" class=" control-label"> Date &nbsp;<span style="color:red;" >*</span></label>
                                    <!--<div class="col-sm-8 ">-->
                                    <div class=" input-group">
                                        <input type="date" class="form-control date-picker" data-date-format="yyyy-mm-dd" value="<?php echo $get_invoice1_header[0]->date; ?>"   name="date" id="date" placeholder="">

                                    </div>
                                    <?php echo form_error('date'); ?>                               
                                </div>  

                            </div> 

                        </div>

                    </div>
                    <!--                    ==========================-->
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                    <div class="box-header with-border">
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool cols" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                        </div> 
                    </div> 

                    <div class="box-body">
                       
                           <div class="<?php if($cusHList[0]->orderBy=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="orderBy" class=" control-label"><?php if($cusHList[0]->orderBytitle==""){ ?>Order By&nbsp; <?php }else{ echo htmlentities($cusHList[0]->orderBytitle); }?> </label>
                                <!--<div class="col-sm-8">-->
                                <select name="orderBy"  id="orderBy" class="form-control" onchange="addNewOredrBy()">
                                    <option></option> 
                                    <option>Add New</option>  
                                    <?php
                                    foreach ($orderBy as $row) {
                                        ?>

                                        <option value="<?php echo $row->name; ?>"<?php
                                        if ($get_invoice2_mid[0]->order_by == $row->name) {
                                            echo 'selected';
                                        }
                                        ?>><?php echo $row->name; ?></option>                                            

                                        <?php
                                    }
                                    ?>                                             
                                </select>

                                <?php echo form_error('orderBy'); ?>
                                <!--</div>-->
                            </div>
                             <div class="<?php if($cusHList[0]->checkedBy=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="chackedBy" class=" control-label"><?php if($cusHList[0]->checkedBytitle==""){ ?>Checked By&nbsp; <?php }else{ echo htmlentities($cusHList[0]->checkedBytitle); }?> </label>
                                <br>  
                                <select name="chackedBy"  id="chackedBy" class="form-control" onchange="addNewCheckBy()">
                                    <option></option> 
                                    <option>Add New</option>  
                                    <?php
                                    foreach ($cheakBy as $row) {
                                        ?>

                                        <option value="<?php echo $row->name; ?>"<?php
                                        if ($get_invoice2_mid[0]->checked_by == $row->name) {
                                            echo 'selected';
                                        }
                                        ?>><?php echo $row->name; ?></option>                                            

                                        <?php
                                    }
                                    ?>                
                                </select>
                                <?php echo form_error('chackedBy'); ?>
                                <!--</div>-->
                            </div>

                            <div class="<?php if($cusHList[0]->buyer=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="byer" class=" control-label"><?php if($cusHList[0]->buyertitle==""){ ?>Buyer&nbsp; <?php }else{ echo htmlentities($cusHList[0]->buyertitle); }?> </label>
                                <!--<div class="col-sm-8">-->
                                <select name="byer"  id="byer" class="form-control" onchange="addNewByear()">
                                    <option></option> 
                                    <option>Add New</option>  
                                    <?php
                                    foreach ($byer as $row) {
                                        ?>

                                        <option value="<?php echo $row->cusInitial; ?>"<?php
                                        if ($get_invoice2_mid[0]->buyer == $row->cusInitial) {
                                            echo 'selected';
                                        }
                                        ?>><?php echo $row->cusName; ?></option>                                            

                                        <?php
                                    }
                                    ?> 
                                </select>
                                <?php echo form_error('byer'); ?>
                                <!--</div>-->
                            </div>
                       

                        
                            <div class="<?php if($cusHList[0]->shipVia=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="shipVia" class=" control-label"><?php if($cusHList[0]->shipViatitle==""){ ?>Ship Via&nbsp; <?php }else{ echo htmlentities($cusHList[0]->shipViatitle); }?> </label>
                                <!--<div class="col-sm-8">-->
                                <select name="shipVia"  id="shipVia" class="form-control" onchange="addShipVia()">
                                    <option></option> 
                                    <option>Add New</option>  
                                    <?php
                                    foreach ($shipVia as $row) {
                                        ?>

                                        <option value="<?php echo $row->name; ?>"<?php
                                        if ($get_invoice2_mid[0]->ship_via == $row->name) {
                                            echo 'selected';
                                        }
                                        ?>><?php echo $row->name; ?></option>                                            

                                        <?php
                                    }
                                    ?> 
                                </select>
                                <?php echo form_error('shipVia'); ?>
                                <!--</div>-->
                            </div>
                            <!--</div>-->
                            <div class="<?php if($cusHList[0]->poNo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="_pono" class="control-label"><?php if($cusHList[0]->poNotitle==""){ ?>PO No&nbsp; <?php }else{ echo htmlentities($cusHList[0]->poNotitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" value="<?php echo $get_invoice2_mid[0]->po_no; ?>" name="pono" id="pono">
                                <?php echo form_error('pono'); ?>
                                <!--</div>-->
                            </div>
                            <div class="<?php if($cusHList[0]->other3=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="other3" class=" control-label"><?php if($cusHList[0]->other3title==""){ ?>Other 3&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other3title); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" value="<?php echo $get_invoice2_mid[0]->other3; ?>"  class="form-control" name="other3" id="other3">
                                <?php echo form_error('other3'); ?>
                                <!--</div>-->
                            </div>


                        
                        
                            <div class="<?php if($cusHList[0]->expDate=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="_Expectdate" class=" control-label"><?php if($cusHList[0]->expDatetitle==""){ ?>Expected Date&nbsp; <?php }else{ echo htmlentities($cusHList[0]->expDatetitle); }?></label>
                                <!--<div class="col-sm-8 ">-->
                                <div class=" input-group">
                                    <input type="text"  value="<?php echo $get_invoice2_mid[0]->expected; ?>"  class="form-control date-picker" data-date-format="yyyy-mm-dd"  name="expectdate" id="expectdate" placeholder="">

                                </div>
                                <?php echo form_error('expectdate'); ?>
                                <!--</div>-->
                            </div>
                            <div class="<?php if($cusHList[0]->jobNo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="jobNo" class=" control-label"><?php if($cusHList[0]->jobNotitle==""){ ?>Job No&nbsp; <?php }else{ echo htmlentities($cusHList[0]->jobNotitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <select name="jobNo"  id="jobNo" class="form-control" onchange="addJobNo()">
                                    <option></option>
                                    <option>Add New</option>
                                    <?php foreach ($jobNo as $jobs) { ?>
                                        <option value="<?php echo $jobs->jobNo ?>"<?php
                                        if ($get_invoice2_mid[0]->job_no == $jobs->jobNo) {
                                            echo 'selected';
                                        }
                                        ?>><?php echo $jobs->jobNo ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('jobNo'); ?>
                                <!--</div>-->
                            </div>

                            <div class="<?php if($cusHList[0]->attent=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="attent" class=" control-label"><?php if($cusHList[0]->attenttitle==""){ ?>Attent&nbsp; <?php }else{ echo htmlentities($cusHList[0]->attenttitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" value="<?php echo $get_invoice2_mid[0]->attent; ?>"  name="attent" id="attent">
                                <?php echo form_error('attent'); ?>
                                <!--</div>-->
                            </div>


                    
                        
                            <div class="<?php if($cusHList[0]->terms=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="terms" class=" control-label"><?php if($cusHList[0]->termstitle==""){ ?>Terms&nbsp; <?php }else{ echo htmlentities($cusHList[0]->termstitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <select name="terms"  id="terms" class="form-control" onchange="addTerms_mod_frm()">
                                    <option></option> 
                                    <option>Add New</option>  
                                    <?php
                                    foreach ($terms as $row) {
                                        ?>

                                        <option value="<?php echo $row->terms; ?>"<?php
                                        if ($get_invoice2_mid[0]->terms == $row->terms) {
                                            echo 'selected';
                                        }
                                        ?>><?php echo $row->terms; ?></option>                                            

                                        <?php
                                    }
                                    ?> 
                                </select>
                                <?php echo form_error('terms'); ?>
                                <!--</div>-->
                            </div>
                            <div class="<?php if($cusHList[0]->dueDate=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="_duedate" class="control-label"><?php if($cusHList[0]->dueDatetitle==""){ ?>Due Date&nbsp; <?php }else{ echo htmlentities($cusHList[0]->dueDatetitle); }?></label>
                                <!--<div class="col-sm-8 ">-->
                                <div class=" input-group">
                                    <input type="text" class="form-control date-picker" value="<?php echo $get_invoice2_mid[0]->due_date; ?>"  data-date-format="yyyy-mm-dd"  name="duedate" id="duedate" placeholder="">

                                </div>
                                <?php echo form_error('duedate'); ?>
                                <!--</div>-->
                            </div> 
                        
                      
                            <div class="<?php if($cusHList[0]->deliverTo=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="deliverTo" class="control-label"><?php if($cusHList[0]->deliverTotitle==""){ ?>Deliver To&nbsp; <?php }else{ echo htmlentities($cusHList[0]->deliverTotitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" value="<?php echo $get_invoice2_mid[0]->deliver_to; ?>" name="deliverTo" id="deliverTo" >
                                <?php echo form_error('deliverTo'); ?>
                                <!--</div>-->
                            </div>
                             <div class="<?php if($cusHList[0]->fob=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="fob" class=" control-label"><?php if($cusHList[0]->fobtitle==""){ ?>FOB&nbsp; <?php }else{ echo htmlentities($cusHList[0]->fobtitle); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" value="<?php echo $get_invoice2_mid[0]->job_order_no; ?>" name="jobOrderNo" id="jobOrderNo" placeholder="jobOrderNo">
                                <?php echo form_error('jobOrderNo'); ?>
                                <!--</div>-->
                            </div>
                       
                       
                             <div class="<?php if($cusHList[0]->other1=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="other1" class=" control-label"><?php if($cusHList[0]->other1title==""){ ?>Other 1&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other1title); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" value="<?php echo $get_invoice2_mid[0]->other1; ?>" name="other1" id="other1" >
                                <?php echo form_error('other1'); ?>
                                <!--</div>-->
                            </div>
                            <div class="<?php if($cusHList[0]->other2=="1"){ ?>form-group-sm  col-sm-2<?php }else{?> hidden<?php }?>">
                                <label for="_other2" class=" control-label"><?php if($cusHList[0]->other2title==""){ ?>Other 2&nbsp; <?php }else{ echo htmlentities($cusHList[0]->other2title); }?></label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" value="<?php echo $get_invoice2_mid[0]->other2; ?>"  name="other2" id="other2" >
                                <?php echo form_error('other2'); ?>
                                <!--</div>-->
                            </div>

                        


                    </div>
                    <!--==================================================================================Table====================================-->

                </div>
                <!--==================================================================================Table====================================-->
                <div class=" col-sm-12">
                    <!--                    <div class="box-header with-border">
                                            <h3 class="box-title"><i class="fa fa-table fa-fw"></i> Table</h3>
                                        </div> -->
                    <div class=" panel panel-body well ">                       
                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
                        <div class="col-sm-12" style=" max-width: 450; overflow-x: scroll;">    <!--max-height: 300px; overflow-y: scroll;-->                        
                            <table id="my_data_table_3invoice" name="my_data_table_3invoice" class="table table-bordered table-striped table-hover table-responsive ">

                                <thead style="background-color: white; " class="form-group-sm">
                                    <tr>
                                        <th style="text-align: center">Item Code</th>
                                        <th style="text-align: center">Description</th>
                                        <th style="text-align: center">Qty</th>
                                        <th style="text-align: center">OnHand</th>
                                        <th style="text-align: center">Rate</th>
                                        <th style="text-align: center">Amount</th>   
  <th <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->discounttitle==""){ ?>Discount%&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle)."%"; }?></th>   
                                        <th <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?></th>     
                                        <th>Total</th>   
                                        <th <?php if($cusHList[0]->class=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->classtitle==""){ ?>Class&nbsp; <?php }else{ echo htmlentities($cusHList[0]->classtitle); }?></th>   
                                        <th <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?></th>   
                                        <th <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> hidden<?php }?>><?php if($cusHList[0]->unittitle==""){ ?>Unit&nbsp; <?php }else{ echo htmlentities($cusHList[0]->unittitle); }?></th>         
                                        <th></th>   
                                        <th>item_Type</th>   

<!--<th>Action </th>-->
                                    </tr>
                                </thead>
                                <tbody>
                                     <?php
                                    $numInvoice = $get_invoice3_table['numRow'];
                                    $item = $itemCmbData['rowCount'];
                                    $site_sel='';
                                    $qtyy=0;
                                    $amount0=0;
                                    $tot0=0;
                                    $disc0=0;

                                    for ($i = 0; $i < $numInvoice; $i++) {
                                        ?>
                                        <tr>
                                            <!--<td id="itemCode_td<?php // echo $i; ?>" ><select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items" id="itemCode_se<?php // echo $i;          ?>"  style="width: 125px" onchange="getDataTblOtherDetails('<?php echo $i; ?>');"> </select></td>onchange="getOtherDetails('<?php // echo $i;          ?>');"-->
                                            <td id="itemCode_td<?php echo $i; ?>" ><select name="itemCode_se<?php echo $i; ?>" class="form-control-sm items" id="itemCode_se<?php echo $i; ?>"  style="width: 125px" onchange="getDataTblOtherDetails('<?php echo $i; ?>');">  <!--onchange="getDataTblOtherDetails-->
                                                    <option></option>
                                                    
                                                    <?php 
                                                    for ($j = 0; $j < $item; $j++) { ?>

                                                        <option value="<?php echo $itemCmbData[$j]['value']; ?>"<?php
                                                        if ($get_invoice3_table['res'][$i]->item == $itemCmbData[$j]['value']) {
                                                            echo 'selected';
                                                        }
                                                        ?>><?php echo $itemCmbData[$j]['text']; ?></option>

                                                    <?PHP } ?>
                                                    
                                                    <!--<option></option>-->
                                                    

                                                </select></td>
                                                <?php 
                                                $rate   =$get_invoice3_table['res'][$i]->rate_3;
                                                $qty    =$get_invoice3_table['res'][$i]->qty_2;
                                                $amount = $rate * $qty;
                                                $amount0+=$amount;
                                                $qtyy   +=$qty;
                                                $dis    = $get_invoice3_table['res'][$i]->discount_6;
                                                $disc0 += $dis;
                                                $tot    = $amount - $dis;
//                                                $tot0   +=$tot;?>
                                            <td id="desc_t<?php echo $i; ?>"><textarea id="desc_td<?php echo $i; ?>" name="desc_td<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9"  ><?php echo $get_invoice3_table['res'][$i]->des_1; ?></textarea>  </td>
                                            
                                                                                                                                                                    
                                                                                                                                                                                                        <td id="qty_td<?php echo $i; ?>"> <input type="number" value="<?php echo number_format($get_invoice3_table['res'][$i]->qty_2, '2', '.', ','); ?>" min="1" class="form-control-sm" name="qty_txt<?php echo $i; ?>" id="qty_txt<?php echo $i; ?>" style="width: 65px;text-align: center;" onchange="calcAmount('<?php echo $i; ?>')" ></td><!--onblur="calcAmount('<?php // echo $i;                                                                                        ?>')" calculations(no) -->
                                            
                                            
                                              <td id="onHand_td<?php echo $i; ?>" >
                                                                    <?php if ($i == 0) { ?>
                                                                        <input id="onHand_txt<?php echo $i; ?>" readonly='' name="onHand_txt<?php echo $i; ?>" class="form-contronHand_inpol-sm" rows="1" placeholder="" style="font-size: 9;width:80px;text-align:center" type="text" /> 
                                                                    <?php } else { ?>
                                                                        <input id="onHand_txt<?php echo $i; ?>" readonly='' name="onHand_txt<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="font-size: 9;width:80px;text-align:center" type="text"/> 

                                                                    <?php } ?>
                                                                </td>
                                                                                                                                                                                                        
                                                                              
                                            <td id="rate_td<?php echo $i; ?>"><input type="text"  value="<?php echo number_format($get_invoice3_table['res'][$i]->rate_3, '2', '.', ','); ?>" min="0" step="0.01" class="form-control-sm"  name="rate_txt<?php echo $i; ?>" id="rate_txt<?php echo $i; ?>" style="width: 75px;text-align: right;" onchange="calcAmount('<?php echo $i; ?>')" onblur="setThousondSelaratorsForGridFeild('rate_txt<?php echo $i; ?>')"></td><!--onblur="calcAmount('<?php // echo $i;       ?>')" -->
                                            <td id="amout_td<?php echo $i; ?>"><input type="text" class="form-control-sm" name="amount_txt<?php echo $i; ?>" value="<?php echo number_format($amount, '2', '.', ',');?>" id="amount_txt<?php echo $i; ?>" style="width: 75px;text-align: right;" onchange="calcRate('<?php echo $i; ?>')" onblur="setThousondSelaratorsForGridFeild('amount_txt<?php echo $i; ?>')" ></td>
                                            <td  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?> id="disRate_td<?php echo $i; ?>"> <input type="text" value="<?php echo number_format($get_invoice3_table['res'][$i]->dis_rate_5, '2', '.', ','); ?>" min="0" step="0.01" class="form-control-sm" name="discountRate_txt<?php echo $i; ?>" id="discountRate_txt<?php echo $i; ?>" style="width: 75px;text-align: right;" onchange="calculateDiscount('<?php echo $i; ?>')"  onblur="setThousondSelaratorsForGridFeild('discountRate_txt<?php echo $i; ?>')"></td>
                                            <td  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>  id="discount_t<?php echo $i; ?>"><input type="text" value="<?php echo number_format($get_invoice3_table['res'][$i]->discount_6, '2', '.', ','); ?>" class="form-control-sm" name="discount_td<?php echo $i; ?>" id="discount_td<?php echo $i; ?>" style="width: 75px;text-align: right;"  onblur="setThousondSelaratorsForGridFeild('discount_td<?php echo $i; ?>')" ></td>
                                            <td id="totAmout_t<?php echo $i; ?>"><input type="text" value="<?php echo number_format($tot, '2', '.', ',');?>"class="form-control-sm" name="totAmout_td<?php echo $i; ?>" id="totAmout_td<?php echo $i; ?>" style="width: 100px;text-align: right;" onblur="setThousondSelaratorsForGridFeild('totAmout_td<?php echo $i; ?>')"  ></td>
                                            <td  <?php if($cusHList[0]->class=="1"){ ?><?php }else{?> hidden<?php }?>  id="class_td<?php echo $i; ?>"><select name="class_se<?php echo $i; ?>" class="form-control-sm ab" id="class_se<?php echo $i; ?>"  style="width: 100px" > 
                                                    <?PHP
                                                    foreach ($classList as $row) {
                                                        ?>
                                                        <option value="<?PHP echo $row->className ?>"<?php
                                                        if ($get_invoice3_table['res'][$i]->class_13 == $row->className) {//dis_rate_5
                                                            echo 'selected';
                                                        }
                                                        ?>><?PHP echo $row->className ?></option>
                                                        <?PHP
                                                    }
                                                    ?>
                                                </select></td>
                                            <td  <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?>  id="site_td<?php echo $i; ?>"><select name="site_se<?php echo $i; ?>" class="form-control-sm ab" id="site_se<?php echo $i; ?>"  style="width: 100px" ><option>
                                                        <?PHP
                                                        foreach ($siteList as $row) {
                                                            ?>
                                                        <option value="<?PHP echo $row->siteName ?>"<?php
                                                        if ($get_invoice3_table['res'][$i]->site_16 == $row->siteName) {
                                                            echo 'selected';
                                                            $site_sel=$get_invoice3_table['res'][$i]->site_16;
                                                        }
                                                        ?>><?PHP echo $row->siteName ?></option>
                                                        <?PHP
                                                    }
                                                    ?>
                                                    </option> </select></td>
                                                    <td  <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> hidden<?php }?>  id="unit_td<?php echo $i; ?>"><input type="text" readonly="" name="unit_se<?php echo $i; ?>" class="form-control-sm ab" id="unit_se<?php echo $i; ?>"  style="width: 50px" value="<?php echo $get_invoice3_table['res'][$i]->unit_15; ?>" /> 
                                                    </td>
<!--                                            <td  <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> hidden<?php }?>  id="unit_td<?php echo $i; ?>"><select name="unit_se<?php echo $i; ?>" class="form-control-sm ab" id="unit_se<?php echo $i; ?>"  style="width: 50px" >
                                                    <option></option> 
                                                    <?PHP
                                                    foreach ($unitList as $row) {
                                                        ?>
                                                        <option value="<?PHP echo $row->unitName ?>"<?php
                                                        if ($get_invoice3_table['res'][$i]->unit_15 ==  $row->unitName ) {
                                                            echo 'selected';
                                                        }
                                                        ?>><?PHP echo $row->unitName ?></option>
                                                        <?PHP
                                                    }
                                                    ?>
                                                </select></td>-->
                                            <td class="text-blue text-right">
                                                <button type="button" onclick="deleteTableRow('<?php echo $i; ?>')" ><i class="fa fa-trash fa-lg" > </i></button><!--Row Delete button -->
                                            </td>
                                              <td id="itm_type_td<?php echo $i; ?>"><input type="text" value="<?php echo $get_invoice3_table['res'][$i]->type; ?>" class="form-control-sm" name="itm_type_txt<?php echo $i; ?>" id="itm_type_txt<?php echo $i; ?>" style="width: 75px;text-align: right;"></td>
                                             <td hidden="" id="up_td<?php echo $i; ?>"><input type="hidden" value="<?php echo $get_invoice3_table['res'][$i]->up; ?>" class="form-control-sm" name="up<?php echo $i; ?>" id="up<?php echo $i; ?>" style="width: 75px;text-align: right;"></td>


                                        </tr>  
                                        <?php
                                    }
                                    ?> 
                                </tbody>
                            </table>
                        </div>
                        <br><br>  <br><br>
                        <div >

                        </div>
                        <div class="col-sm-12 row">
                            <div class="col-sm-2 ">
                                <div class="form-group-sm col-sm-12">
                                    <label for="qty" style="text-align: center" class=" control-label ">&nbsp;&nbsp;&nbsp;Qty &nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" style="text-align:center" name="qty" id="qty"  value="<?php echo  number_format($qtyy, '2', '.', ',');?>" readonly>
                                    <?php echo form_error('qty'); ?>
                                    <!--</div>-->
                                </div>  
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group-sm col-sm-12">
                                    <label for="amount" class=" control-label">Amount&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" style="text-align: right" class="form-control" name="amount" id="amount" value="<?php echo  number_format($amount0, '2', '.', ',');?>" readonly>
                                    <?php echo form_error('amount'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                           <div class="col-sm-2  <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <div class="form-group-sm col-sm-12">
                                    <label for="discount" class=" control-label"><?php if($cusHList[0]->discounttitle==""){ ?>Discount&nbsp; <?php }else{ echo htmlentities($cusHList[0]->discounttitle); }?> </label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" name="discount" id="discount" style="text-align: right" value="<?php echo  number_format($disc0, '2', '.', ',');?>" readonly>
                                    <?php echo form_error('discount'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div class="col-sm-2  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <div class="form-group-sm col-sm-12">
                                    <label for="nbtTotal" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> Total&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" style="text-align: right"  name="nbtTotal" id="nbtTotal"  style="text-align: right"  value="<?php echo  number_format($get_invoice4_footer[0]->totalAmount1, '2', '.', ',');?>" readonly>
                                    <?php echo form_error('nbtTotal'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                             <div class="col-sm-2  <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <div class="form-group-sm col-sm-12 ">
                                    <label for="vatAmount" class="control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?> Amount&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                    <input type="text" class="form-control" name="vatAmount" id="vatAmount" style="text-align: right"  value="<?php echo  number_format($get_invoice4_footer[0]->totalAmount3, '2', '.', ',');?>" readonly>
                                    <?php echo form_error('vatAmount'); ?>
                                    <!--</div>-->
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group-sm col-sm-12">
                                    <label for="addLines" class="control-label">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                    <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>
                                    <!--<button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right " onclick="refreshPage()"><i class="fa fa-eraser"></i> Refesh</button>-->


                                </div>
                            </div>
                        </div>

                    </div>
                    <!--=========Table footer============-->

                    <!--<div class="panel panel-body well">cfgcgg </div>-->
                    <!--<div class="">-->
                    <div class="col-sm-12 row">
                        <div class="col-sm-2 ">

                            <div class="form-group-sm col-sm-12">
                                <label for="currency" class=" control-label">Currency &nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly="" value="" name="currency" id="currency"  >
                                <?php echo form_error('currency'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-1">   
                            <!--<div class="col-sm-2">-->

                            <div class="form-group-sm col-sm-">
                                <label for="rate" class="control-label">Rate&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" name="rate" id="rate" >
                                <?php echo form_error('rate'); ?>
                                <!--</div>-->
                            </div>
                        </div>

                        <div class="col-sm-3">     
                            <div class="form-group-sm col-sm-12">
                                <label for="cmbAccount" class="control-label">Account &nbsp; </label>
                                <!--<div class="col-sm-8">-->
                                <select name="cmbAccount"  id="cmbAccount" class="form-control" >
                                    <?php
                                    $item = $accountCmbData['rowCount'];
                                    for ($j = 0; $j < $item; $j++) {
                                        ?>
                                        <option value="<?php echo $accountCmbData[$j]['value']; ?>"><?php echo $accountCmbData[$j]['text']; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('nbt'); ?>
                                <!--</div>-->
                            </div>

                        </div>

                        <div class="col-sm-2">                               

                        </div>
                        <div class="col-sm-2 ">
                            <div class="form-group-sm col-sm-12 <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> hidden<?php }?>">
                             
                                <label for="site" class="control-label"><?php if($cusHList[0]->sitetitle==""){ ?>Site&nbsp; <?php }else{ echo htmlentities($cusHList[0]->sitetitle); }?><font color="red"><?php if($this->siteValidate==1){echo "*";}?></font>  </label>
                                <!--<div class="col-sm-8">-->
                                <select name="site"  id="site" class="form-control" onchange="addNewSite()"  <?php if($this->siteValidate==1){echo " required";}?>>
                                    <option value="<?php echo $get_invoice4_footer[0]->footer_cmb;?>"><?php echo $get_invoice4_footer[0]->footer_cmb;?></option>  
                                    <option></option>  
                                    <?php if($_SESSION['session_user_data']['userAssignSite']>0){?>
                                                <option disabled="true">Add New</option> 
                                               <?php }else{?>
                                        <option>Add New</option>  
                                        
                                        <?php }?>
                                    <?php foreach ($siteList as $sites) { ?>
                                        <option value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('site'); ?>
                                <!--</div>-->
                            </div>



                        </div>
                        <input type="hidden" value="<?php echo $id; ?>" class="form-control"  name="id" id="id" placeholder="">
                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12">
                                <label for="totAmount" class="control-label">Total Amount&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" style="text-align: right;" value="<?php echo  number_format($get_invoice4_footer[0]->subTotal, '2', '.', ',');?>"  name="totAmount" id="totAmount" >
                                <?php echo form_error('other1'); ?>
                                <!--</div>-->
                            </div>

                        </div>
                    </div>
                    <!--</div>-->
                    <div class="col-sm-12 row ">
                        <div class="col-sm-6">
                            <div class="form-group-sm col-sm-12">
                                <label for="memo" class="control-label">Memo&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <textarea  class="form-control" name="memo" id="memo" style="width: max-content" ><?php echo $get_invoice1_header[0]->memo; ?></textarea>
                                <?php echo form_error('memo'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <!--<div class="col-sm-2"></div>-->
                        <!--<div class="col-sm-2"></div>-->

                        <!--<fieldset>-->
                        <div class="col-sm-2  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <div class="form-group-sm col-sm-12">
                                    <label for="nbtTotal" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> Total&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                <select name="nbt"  id="nbt" class="form-control" onchange="calculateNbt()" >
                                    <option></option>
                                    <option>Add New</option> 
<?php
                                    foreach ($tx_nbt as $nbt) {
                                        ?>
                                        <option value="<?php echo $nbt->rate; ?>"<?php if( $nbt->rate === $get_invoice4_footer[0]->cmb2){echo 'selected';}?>><?php echo $nbt->rate; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('nbt'); ?>
                                <!--</div>-->
                            </div>
                            <div class="col-sm-2  <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <div class="form-group-sm col-sm-12 ">
                                    <label for="vatAmount" class="control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?> Amount&nbsp;</label>
                                    <!--<div class="col-sm-8">-->
                                <select name="vat"  id="vat" class="form-control" onchange="calculateVat()">
                                    <option></option>  
                                    <option>Add New</option> 
                                    <?php
                                    foreach ($tx__vat as $vat) {
                                        ?>
                                        <option value="<?php echo $vat->rate; ?>"<?php
                                        if ($get_invoice4_footer[0]->cmb1 == $vat->rate) {
                                            echo 'selected';
                                        }
                                        ?>><?php echo $vat->rate; ?></option>
                                        <?php
                                    }
                                    ?>
                                </select>
                                <?php echo form_error('vat'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->nbt=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <label for="nbt" class="control-label"><?php if($cusHList[0]->nbttitle==""){ ?>NBT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->nbttitle); }?> % &nbsp; </label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" value="<?php echo  number_format($get_invoice4_footer[0]->totalAmount1, '2', '.', ',');?>" name="txtNbt" id="txtNbt" onchange="totalNBT()" style="text-align: right" >
                                <?php echo form_error('txtNbt'); ?>
                                <!--</div>-->
                            </div>
                            <div class="form-group-sm col-sm-12  <?php if($cusHList[0]->vat=="1"){ ?><?php }else{?> hidden<?php }?>">
                                <label for="vat" class="control-label"><?php if($cusHList[0]->vattitle==""){ ?>VAT&nbsp; <?php }else{ echo htmlentities($cusHList[0]->vattitle); }?> %&nbsp; </label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" value="<?php echo  number_format($get_invoice4_footer[0]->totalAmount3, '2', '.', ',');?>" name="txtVat" id="txtVat"  style="text-align: right" >
                                <?php echo form_error('txtVat'); ?>
                                <!--</div>-->
                            </div>
                        </div>
      
                        <!--                        </fieldset>-->
                        <div class="col-sm-2">
                            <div class="form-group-sm col-sm-12">
                                <label for="subTot" class=" control-label">Sub Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" value="<?php echo  number_format($get_invoice4_footer[0]->subTotal, '2', '.', ',');?>" style="text-align: right" name="subTot" id="subTot" >
                                <?php echo form_error('subTot'); ?>
                                <!--</div>-->
                            </div>
                            <div class="form-group-sm col-sm-12">
                                <label for="txtTot" class="control-label-sm">Total&nbsp;</label>
                                <!--<div class="col-sm-8">-->
                                <input type="text" class="form-control" readonly=""  value="<?php echo number_format($get_invoice4_footer[0]->totalAmount4, '2', '.', ',') ;?>" style="text-align: right;font-weight: bold;" name="txtTot" id="txtTot" >
                                <?php echo form_error('txtTot'); ?>
                                <!--</div>-->
                            </div>
                        </div>
                    </div>


                </div>
                <div style="clear:both;"></div>
                <!--=========End Table footer============-->
                <div class="box-footer" >
<!--                    <div class="row pull-left" style="position:fixed;bottom:0px ;background: #193048 ;height:6%;  width:  100%;box-sizing: border-box;display: table;table-layout: fixed; width: max-content">-->
                        <div class="col-sm-12 btn-toolbar  " >                            
                               <button type="submit"  value="update_print" onclick="document.getElementById('Purches_requsisition').target = '_blank'" id="update_print" name="update_print" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Print preview</button>
                            <button type="reset" value="remove" name="remove" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>
                                <button type="button" name="remove" value="remove"  onclick="$('#approveModall').modal('show');" class="btn btn-danger pull-right "  >Delete</button>

    <button type="button" id="update_" name="update_" value="update_" class="btn bg-purple pull-right" onclick="document.getElementById('Purches_requsisition').target = '';viewComfirmUpdate()">Update</button>
			
                                <!--<button type="submit" value="update" name="update" class="btn bg-purple  pull-right "><i class="fa fa-arrow-circle-up" style="position: static"></i> Update</button>-->
<!--                                <button type="submit" value="print" id="print" name="print" class="btn btn-success pull-right  "><i class="fa fa-print" style="position: static"></i> Print.</button>-->
                            
<!--                        </div>-->
                    </div>
                </div>
                <!--==================================================================================Models====================================-->

                <!--======================model Order By============================-->
                <div  class="modal fade"  tabindex="-1"   data-backdrop="static" data-keyboard="false" id="orderByModal">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Order By</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="txtoderByName" class="col-sm-3 control-label">Enter Name&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="txtoderByName" id="txtoderByName" >    
                                        <label for="lblorderDetails" id="lblorderDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-sm-8">
                                    <button type="button"  id="btnSaveOrder" class="btn btn-info oredrBy"  onclick="saveOrderByPopup()"><i class="fa fa-arrow-circle-up"></i> Save</button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!--======================model Check By============================-->
                <div class="modal fade" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="checkByModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Check By</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="txtCheckBy" class="col-sm-3 control-label">Enter Name&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="txtCheckBy" id="txtCheckBy" >       
                                        <label for="lblCheckByDetails" id="lblCheckByDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-sm-11">
                                    <button type="button"  id="btnSaveCheakBy" class="btn btn-info oredrBy"  onclick="saveCheakByPopup()"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button"  id="btnSaveCheakBy" class="btn btn-success oredrBy" data-dismiss="modal"  onclick="saveCheakByPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                    <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!--======================model Byear============================-->
                <div class="modal fade" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="ByerModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Byer</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="txtoderByName" class="col-sm-3 control-label">Enter Name&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="txtByer" id="txtByer" >  
                                        <label for="lblByerDetails1" id="lblByerDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-sm-11">
                                    <button type="button"  id="btnSaveByer" class="btn btn-info "  onclick="saveByearPopup()"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button"  id="btnSaveByer" class="btn btn-success " data-dismiss="modal"  onclick="saveByearPopup()"><i class="fa fa-arrow-circle-up"></i>Save & Close</button>
                                    <!--<button type="button"  id="btnSaveByer" class="btn btn-info " data-dismiss="modal"  onclick="saveByearPopup()"><i class="fa fa-arrow-circle-up"></i>Save</button>-->
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!--======================model ship Via============================-->
                <div class="modal fade" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="shipViaModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">ship Via</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="txtShipVia" class="col-sm-3 control-label">Enter Name&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="txtShipVia" id="txtShipVia" >   
                                        <label for="lblShipViaDetails" id="lblShipViaDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-sm-11">
                                    <button type="button"  id="btnSaveShipVia" class="btn btn-info oredrBy"  onclick="saveShipViaPopup()"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button"  id="btnSaveShipVia" class="btn btn-success oredrBy" data-dismiss="modal"  onclick="saveShipViaPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!--======================model job No ============================-->
                <div class="modal fade" tabindex="-1"   data-backdrop="static" data-keyboard="false" id="jobNoModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Job Number</h4>
                            </div>
                            <div class="modal-body">
                                <!--                                <div class="form-group">
                                                                    <label for="txtjobNo" class="col-sm-3 control-label">Enter Name&nbsp;</label>
                                                                    <div class="col-sm-8">
                                                                        <input type="text" class="form-control" name="txtjobNo" id="txtjobNo" >   
                                                                        <label for="lblobNo" id="lblobNo" class="col-sm- control-label">&nbsp;</label>
                                                                    </div>
                                                                </div>-->
                                <div class="form-group">
                                    <label for="jobNum" class="col-sm-3 control-label">Job No&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="jobNum" id="jobNum" placeholder=" job No">
                                        <?php echo form_error('name'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="details" class="col-sm-3 control-label">Details&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="details" id="details" placeholder=" details">
                                        <?php echo form_error('name'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="modVenName" class="col-sm-3 control-label">Customer&nbsp;</label>
                                    <div class="col-sm-8">
                                        <select name="modVenName"  id="modVenName" class="form-control  "onclick="addNewvender()"  >
                                            <option></option>                                     
                                            <?php
                                            foreach ($venderList as $venders) {
                                                ?>
                                                <option  value="<?php echo $venders->cusName; ?>"><?php echo $venders->cusName; ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="modsite" class="col-sm-3 control-label">Site&nbsp;</label>
                                    <div class="col-sm-8">
                                        <select name="modsite"  id="modsite" class="form-control" >
                                            <option></option>   
                                            <?php foreach ($siteList as $sites) { ?>
                                                <option value="<?php echo $sites->siteName ?>"><?php echo $sites->siteName ?></option>
                                                <?php
                                            }
                                            ?>
                                        </select>

                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="start_dt" class="col-sm-3 control-label">Start Date &nbsp;</label>

                                    <div class="col-sm-8 ">
                                        <div class=" input-group">
                                            <input type="text" class="form-control  date-picker required" data-date-format="yyyy-mm-dd" value="<?php echo $to1; ?>"  name="start_dt" id="start_dt" placeholder="">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="end_dt" class="col-sm-3 control-label">End Date&nbsp;</label>
                                    <div class="col-sm-8 ">
                                        <div class=" input-group">
                                            <input type="text" class="form-control date-picker required" data-date-format="yyyy-mm-dd"  name="end_dt" id="end_dt" placeholder="">
                                            <div class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <!--<label for="lblShipViaDetails" id="lblShipViaDetails" class="col-sm- control-label">zc&nbsp;</label>-->
                                </div>
                                <div class="form-group">
                                    <label for="k" id="lblShipViaDetails" class="col-sm-3 control-label">&nbsp;</label>
                                    <div class="col-sm-8 ">
                                        <label for="lbljobNoDetails" id="lbljobNoDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <div class="col-sm-11">
                                    <button type="button"  id="btnSaveShipVia" class="btn btn-info oredrBy"  onclick="savejobNoPopup()"><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                    <button type="button"  id="btnSaveShipVia" class="btn btn-success " data-dismiss="modal"  onclick="savejobNoPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!--======================model Terms============================-->
                <div class="modal fade termsModal " tabindex="-1"  style="z-index: 100000"  data-backdrop="static" data-keyboard="false" id="termsModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center ">

                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Terms</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="txtterms" class="col-sm-3 control-label">Terms&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="txtterms" id="txtterms" >    
                                        <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label for="txtterms" class="col-sm-3 control-label">Net Due In&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control" name="txtterms" id="txtterms" >    
                                        <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                                    </div>
                                    <label  class="col-sm-3">days</label> 

                                </div>
                                <div class="form-group">
                                    <label for="txtterms" class="col-sm-3 control-label">Discount Percentage is&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="txtterms" id="txtterms" >    
                                        <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label for="txtterms" class="col-sm-3 control-label">Discount if paid within&nbsp;</label>
                                    <div class="col-sm-5">
                                        <input type="text" class="form-control col-sm-8" name="txtterms" id="txtterms" >  
                                        <label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                    <label  class="col-sm-3">days</label> 

                                </div>
                            </div>

                            <div class="flex-columns" >
                                <div class=" modal-footer">
                                    <!--<div class="navbar-header">-->
                                    <div class="col-sm-11">
                                        <button type="button"  id="btnSaveterms" name="btnSaveterms" class="btn btn-info oredrBy "  onclick="saveTermsPopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                        <button type="button"  id="btnSaveterms" class="btn btn-success " data-dismiss="modal"  onclick="saveTermsPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                        <!--                                </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!--======================model NBT tax Code Popup============================-->
                <div class="modal fade taxCodeModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="taxCodeModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center ">

                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Tax Code</h4>
                            </div>
                            <div class="modal-body">

                                <div class="form-group">
                                    <label for="modtxCode" class="col-sm-3 control-label">Select Tax Code&nbsp;</label>
                                    <div class="col-sm-8">
                                        <select name="modtxCode"  id="modtxCode" class="form-control" >
                                            <option></option>   
                                            <option value="NBT">NBT</option>   
                                            <option value="VAT">VAT</option>   

                                        </select>

                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="txtrate" class="col-sm-3 control-label">Rate %&nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="txtrate" id="txtrate"  style="text-align: right">    
                                        <!--<label for="termsDetails" id="termsDetails" class="col-sm- control-label">&nbsp;</label>-->
                                    </div>

                                </div>
                                <div class="form-group">
                                    <label for="taxDesc" class="col-sm-3 control-label">
                                        Description
                                    </label>
                                    <div class="col-sm-8">
                                        <textarea id="taxDesc" name="taxDesc" class="form-control" placeholder="description"  ></textarea>

                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="k" id="g" class="col-sm-3 control-label">&nbsp;</label>
                                    <div class="col-sm-8 ">
                                        <label for="lblTaxCodeDetails" id="lblTaxCodeDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>

                            </div>

                            <div class="flex-columns" >
                                <div class=" modal-footer">
                                    <!--<div class="navbar-header">-->
                                    <div class="col-sm-11">
                                        <button type="button"  id="btnSavetaxCode" name="btnSavetaxCode" class="btn btn-info oredrBy "  onclick="savetaxCodePopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                        <button type="button"  id="btnSavetaxCode" class="btn btn-success " data-dismiss="modal"  onclick="savetaxCodePopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                        <!--                                </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!--======================model Site============================-->
                <div class="modal fade sitesModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="sitesModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center ">

                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Site List</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="modSite" class="col-sm-3 control-label">Site Name &nbsp;</label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="sitename" id="sitename" placeholder="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="telophone" class="col-sm-3 control-label">Telephone &nbsp;

                                    </label>
                                    <div class="col-sm-8">
                                        <input type="text"  class="form-control" name="telophone" id="telophone" placeholder="" >
                                        <!--<input class="form-control" type="text" data-mask="" data-inputmask=""mask>-->
                                        <!--<input class="form-control" type="text" data-mask="" data-inputmask=""mask:>-->

                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="siteadd" class="col-sm-3 control-label">
                                        Address
                                    </label>
                                    <div class="col-sm-8">
                                        <textarea id="siteadd" name="siteadd" class="form-control" placeholder="address"  ></textarea>

                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="k" id="f" class="col-sm-3 control-label">&nbsp;</label>
                                    <div class="col-sm-8 ">
                                        <label for="lblsiteDetails" id="lblsiteDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>
                                </div>

                            </div>

                            <div class="flex-columns" >
                                <div class=" modal-footer">
                                    <!--<div class="navbar-header">-->
                                    <div class="col-sm-11">
                                        <button type="button"  id="btnSavesite" name="btnSavesite" class="btn btn-info oredrBy "  onclick="saveSitePopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                        <button type="button"  id="btnSavesite" class="btn btn-success " data-dismiss="modal"  onclick="saveSitePopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                        <!--                                </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <!--======================model Class============================-->
                <div class="modal fade ClassModal " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="ClassModal" role="dialog">
                    <div class="modal-dialog">

                        <!-- Modal content-->
                        <div class="modal-content center ">

                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Class List</h4>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="class_name" class="col-sm-3 control-label">Class Name &nbsp;<span style="color: red">*</span></label>
                                    <div class="col-sm-8">
                                        <input type="text" class="form-control" name="class_name" id="class_name" placeholder=" class name">

                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="desc" class="col-sm-3 control-label">
                                        Description &nbsp;
                                    </label>
                                    <div class="col-sm-8">
                                        <textarea id="desc" name="desc" class="form-control" placeholder="description"  ></textarea>

                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="k" id="f" class="col-sm-3 control-label">&nbsp;</label>
                                    <div class="col-sm-8 ">
                                        <label for="lblClassDetails" id="lblClassDetails" class="col-sm- control-label">&nbsp;</label>
                                    </div>


                                </div>

                                <div class="flex-columns" >
                                    <div class=" modal-footer">
                                        <!--<div class="navbar-header">-->
                                        <div class="col-sm-11">
                                            <button type="button"  id="btnSaveClass" name="btnSaveClass" class="btn btn-info oredrBy "  onclick="saveClassPopup()" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                            <button type="button"  id="btnSaveClass" class="btn btn-success " data-dismiss="modal"  onclick="saveClassPopup()"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                            <!--                                </div>-->
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
               

                <!--</div>-->
                <!--==================================================================================Models====================================-->
                <input type="text" class="form-control"  name="rowCount" id="rowCount" value="<?php echo count($get_invoice3_table)+1; ?>" >   
                <!--</div>-->
            </form>  
            <!--</div>-->
  <!--======================model customer List============================-->
            <form id="vendormod" class="form-horizontal  center ">
                <div class="modal fade venderModal  " tabindex="-1"   data-backdrop="static" data-keyboard="false" id="venderModal" role="dialog">
                    <!--<form id="vendormodWWW">-->
                    <div class=" modal-lg modal-dialog center ">

                        <!-- Modal content-->
                        <div class="  modal-content  center ">

                            <div class="modal-header">
                                <button type="button" class="close" onclick="clearAddNewText('venName');" data-dismiss="modal">&times;</button>
                                <h4 class="modal-title">Customer List</h4>
                            </div>
                            <div class="modal-body">
                                <!-- Start=============================  -->
                                <ul class="nav nav-tabs">
                                    <li class="active"><a data-toggle="tab" href="#addressInfo">Address Info</a></li>
                                    <li><a data-toggle="tab" href="#additionalInfo">Additional Info</a></li>

                                </ul>
                                <br>
                                <div class="box-body tab-content">
                                    <div id="addressInfo" class="col-sm-12 tab-pane fade in active">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label for="customer_mod_txt" class="col-sm-4 control-label">Customer&nbsp;<span style="color:red;" >*</span></label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="customer_mod_txt" id="customer_mod_txt" onblur="isVenderExist()"  placeholder=" name">
                                                    <?php echo form_error('customer_mod_txt'); ?>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="code_md_txt" class="col-sm-4 control-label">Code &nbsp;  </label>
                                                <div class="col-sm-8">
                                                    <input type="text"  class="form-control" name="code_md_txt" id="code_md_txt" placeholder=" code">
                                                    <?php echo form_error('code'); ?>
                                                    <!--value="<?php // echo set_value('code_md_txt');                                                                                  ?>"-->
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="companyName_md_txt" class="col-sm-4 control-label">Company Name&nbsp;</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="companyName_md_txt" id="companyName_md_txt" placeholder=" company name">
                                                    <?php echo form_error('companyName_md_txt'); ?>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="currency_md_txt" class="col-sm-4 control-label">Currency&nbsp;<span style="color:red;" >*</span></label>
                                                <div class="col-sm-8">                                                
                                                    <select name="currency_md_txt" readonly="" id="currency_md_txt" class="form-control" onchange="/*addCurrency()*/">
                                                        <option></option> 
                                                        <!--<option>Add New</option>-->  
                                                        <?php
//                                                                foreach ($currency as $row) {
                                                        ?>

                                                        <option value="<?php echo 'LKR'; ?>"<?php echo 'selected'; ?>><?php echo 'LKR'; ?></option>                                            
                                                            <!--<option value="<?php // echo  LKR;         ?>"><?php // echo  $_SESSION['session_user_data']['homeCurr'];         ?></option>-->                                            
                                                            <!--<option value="<?php // echo $row->curanSymble;         ?>"><?php // echo $row->curanSymble;         ?></option>-->                                            

                                                        <?php
//                                                                }
                                                        ?> 
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="contact_md_txt" class="col-sm-4 control-label">Contact Person&nbsp; </label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="contact_md_txt" id="contact_md_txt" >
                                                    <?php echo form_error('contact'); ?>
                                                </div>
                                            </div>



                                        </div><!--Ene one solumn display-->

                                        <div class="col-sm-6">


                                            <div class="form-group">
                                                <label for="phone_md_txt" class="col-sm-3 control-label">Phone&nbsp; </label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="phone_md_txt" id="phone_md_txt" placeholder=" phone">
                                                    <?php echo form_error('name'); ?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="Fac_md_txt" class="col-sm-3 control-label">Fax &nbsp;</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="Fac_md_txt" id="Fac_md_txt" placeholder=" fax">
                                                    <?php echo form_error('name'); ?>
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label for="Email_md_txt" class="col-sm-3 control-label">Email&nbsp;</label>
                                                <div class="col-sm-8">
                                                    <input type="email" class="form-control" name="Email_md_txt" id="Email_md_txt" placeholder=" email" onblur="checkEmail()">
                                                    <?php echo form_error('Email_md_txt'); ?>
                                                </div>
                                            </div>


                                            <div class="form-group">
                                                <label for="address_mdtxt" class="col-sm-3 control-label">
                                                    Address &nbsp;
                                                </label>
                                                <div class="col-sm-8">
                                                    <textarea id="address_mdtxt" name="address_mdtxt" class="form-control" placeholder="address"  ></textarea>
                                                    <?php echo form_error('address'); ?>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="col-sm-12">
                                            <div class="form-group">
                                                <!--<label for="k" id="f" class="col-sm- control-label">&nbsp;</label>-->
                                                <div class="col-sm-12 ">
                                                    <label for="lblVenderListDetails" id="lblVenderListDetails" class="col-sm- control-label">&nbsp;</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="additionalInfo" class="tab-pane fade in">
                                        <div class="col-sm-12">
                                            <div class="col-sm-6 ">
                                                <div class="form-group">
                                                    <label for="mod_terms" class="col-sm-4 control-label">Terms&nbsp;</label>
                                                    <div class="col-sm-8">
                                                        <select name="mod_terms"  id="mod_terms" class="form-control" onchange="addTerms_mod()">
                                                            <option></option> 

                                                            <option > </option >
                                                            <option >Add New</option>  
                                                            <?php
                                                            foreach ($terms as $row) {
                                                                ?>

                                                                <option value="<?php echo $row->terms; ?>"><?php echo $row->terms; ?></option>                                            

                                                                <?php
                                                            }
                                                            ?> 
                                                        </select>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 ">

                                                <div class="form-group">
                                                    <label for="vat_no" class="col-sm-3 control-label">VAT No &nbsp;  </label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" style="text-align: right" name="vat_no" id="vat_no" placeholder=" vat no">
                                                        <?php echo form_error('code'); ?>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label for="sat_no" class="col-sm-3 control-label">SVAT No&nbsp;</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" style="text-align: right" name="sat_no" id="sat_no" placeholder=" sat no">
                                                        <?php echo form_error('sat_no'); ?>
                                                    </div>
                                                </div>

                                                <div class="form-group">
                                                    <label for="crid_lim" class="col-sm-3 control-label">Credit Limit &nbsp;</label>
                                                    <div class="col-sm-8">
                                                        <input type="text" class="form-control" style="text-align: right" name="crid_lim" id="crid_lim" placeholder="" onblur="convertDecimalPoint()">
                                                        <?php echo form_error('crid_lim'); ?>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="flex-columns" >
                                <div class=" modal-footer">
                                    <!--<div class="navbar-header">-->
                                    <div class="col-sm-11">
                                        <button type="button"  id="btnSaveVender" name="btnSaveVender" class="btn btn-info oredrBy "  onclick="saveVenderPopup('save&new')" ><i class="fa fa-arrow-circle-up"></i> Save & New</button>
                                        <button type="button"  id="btnSaveVender" class="btn btn-success "   onclick="saveVenderPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i> Save & Close</button>
                                        <!--                                </div>-->
                                    </div>
                                </div>
                            </div>
                        </div>


                    </div>
                    <!--</form>-->
                </div>
            </form>

            <script>
                window.onload = function () {
                    //                    setItemComboWithSpace();
                    $('#rowCount').hide();
                    //                    dasableciescape();
//                    footerTxtZero();
                }
//                function getRate() {
//                    var currncy = document.getElementById("currency").value;
//                    $.ajax({
//                        url: "<?php // echo base_url("Invoice_control/getRate");                 ?>",
//                        type: 'POST',
//                        data: {
//                            "currncy": currncy,
//                        },
//                        success: function (data) {
//                            var json_value = JSON.parse(data);
//                            document.getElementById('rate').value = json_value[0]['rate'];
//
//                        }
//                    });
//                }


                function saveTermsPopup() {
                    var terms = document.getElementById("txtterms").value;
                    //                    document.getElementById('termsDetails').innerHTML = '';
                    if (terms != '') {
                        $.ajax({
                            url: "<?php echo base_url("Purches_requsisition_Control/saveTermsPopup"); ?>",
                            type: 'POST',
                            data: {
                                "terms": terms,
                            },
                            success: function (data) {
                                //                                alert(data);
                                if (data == 'TRUE') {
                                    document.getElementById('termsDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('termsDetails').style.color = "Lime";
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('terms'),
                                            newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined')
                                    {
                                        newOption.textContent = terms;
                                    }
                                    else
                                    {
                                        newOption.innerText = terms;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("txtterms").value = '';
                                    document.getElementById("terms").value = terms;

                                    //                                    var a = document.getElementById("lblErr");
                                    //                                    a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }
                                return;
                            }
                        });
                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('termsDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('termsDetails').style.color = "Red";
                    }
                }
                function savejobNoPopup() {
                    var jobno = document.getElementById("jobNum").value;
                    var details = document.getElementById("details").value;
                    var customer = document.getElementById("modVenName").value;
                    var site = document.getElementById("modsite").value;
                    var startDT = document.getElementById("start_dt").value;
                    var endDT = document.getElementById("end_dt").value;
                    //                    document.getElementById('termsDetails').innerHTML = '';
                    if (jobno != '') {
                        $.ajax({
                            url: "<?php echo base_url("Purches_requsisition_Control/saveJobNoPopup"); ?>",
                            type: 'POST',
                            data: {
                                "jobno": jobno,
                                "details": details,
                                "customer": customer,
                                "site": site,
                                "startDT": startDT,
                                "endDT": endDT,
                            },
                            success: function (data) {
                                if (data == 'exist') {
                                    document.getElementById('lbljobNoDetails').innerHTML = 'Job Number Already Exist.';
                                    document.getElementById('lbljobNoDetails').style.color = "Red";

                                } else {
                                    if (data == 'TRUE') {
                                        document.getElementById('lbljobNoDetails').innerHTML = 'Data has been submitted!';
                                        document.getElementById('lbljobNoDetails').style.color = "Green";
                                        //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                        var mySelect = document.getElementById('jobNo'),
                                                newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = jobno;
                                        }
                                        else
                                        {
                                            newOption.innerText = jobno;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("jobNum").value = '';
                                        document.getElementById("details").value = '';
                                        document.getElementById("modVenName").value = '';
                                        document.getElementById("start_dt").value = '';
                                        document.getElementById("end_dt").value = '';
                                        document.getElementById("modsite").value = '';
                                        document.getElementById("jobNo").value = jobno;
                                    } else {

                                    }

                                }


                                return;
                            }
                        });
                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('lbljobNoDetails').innerHTML = 'First Enter Job Number.';
                        document.getElementById('lbljobNoDetails').style.color = "Red";
                    }
                }
                function saveOrderByPopup() {
                    var orderBy = document.getElementById("txtoderByName").value;// this is order by textbox value. 
                    //                    document.getElementById('termsDetails').innerHTML = '';
                    if (orderBy != '') {
                        $.ajax({
                            url: "<?php echo base_url("Purches_requsisition_Control/saveOrderByPopup"); ?>",
                            type: 'POST',
                            data: {
                                "orderBy": orderBy,
                            },
                            success: function (data) {
                                //                                alert(data);
                                if (data == 'TRUE') {
                                    document.getElementById('lblorderDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('lblorderDetails').style.color = "Lime";
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('orderBy'),
                                            newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined')
                                    {
                                        newOption.textContent = orderBy;
                                    }
                                    else
                                    {
                                        newOption.innerText = orderBy;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("txtoderByName").value = '';
                                    document.getElementById("orderBy").value = orderBy;

                                    //                                    var a = document.getElementById("lblErr");
                                    //                                    a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }
                                return;
                            }
                        });
                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('lblorderDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('lblorderDetails').style.color = "Red";
                    }
                }
                function saveShipViaPopup() {
                    var shipVia = document.getElementById("txtShipVia").value;// this is order by textbox value. 
                    //                    document.getElementById('termsDetails').innerHTML = '';
                    if (shipVia != '') {
                        $.ajax({
                            url: "<?php echo base_url("Purches_requsisition_Control/saveShipViaPopup"); ?>",
                            type: 'POST',
                            data: {
                                "shipVia": shipVia,
                            },
                            success: function (data) {
                                //                                alert(data);
                                if (data == 'TRUE') {
                                    document.getElementById('lblShipViaDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('lblShipViaDetails').style.color = "Lime";
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('shipVia'),
                                            newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined')
                                    {
                                        newOption.textContent = shipVia;
                                    }
                                    else
                                    {
                                        newOption.innerText = shipVia;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("txtShipVia").value = '';
                                    document.getElementById("shipVia").value = shipVia;

                                    //                                    var a = document.getElementById("lblErr");
                                    //                                    a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }
                                return;
                            }
                        });
                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('lblShipViaDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('lblShipViaDetails').style.color = "Red";
                    }
                }
                function saveByearPopup() {
                    var txByer = document.getElementById("txtByer").value;// this is txtByer textbox value. 
                    //                    document.getElementById('termsDetails').innerHTML = '';
                    if (txByer != '') {
                        $.ajax({
                            url: "<?php echo base_url("Purches_requsisition_Control/saveByearPopup"); ?>",
                            type: 'POST',
                            data: {
                                "txByer": txByer,
                            },
                            success: function (data) {
                                //                                alert(data);
                                if (data == 'TRUE') {
                                    document.getElementById('lblByerDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('lblByerDetails').style.color = "Lime";
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('byer'),
                                            newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined')
                                    {
                                        newOption.textContent = txByer;
                                    }
                                    else
                                    {
                                        newOption.innerText = txByer;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("txtByer").value = '';
                                    document.getElementById("byer").value = txByer;

                                    //                                    var a = document.getElementById("lblErr");
                                    //                                    a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }
                                return;
                            }
                        });
                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('lblByerDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('lblByerDetails').style.color = "Red";
                    }
                }
                function savetaxCodePopup() {
                    var txCode = document.getElementById("modtxCode").value;
                    var txtrate = document.getElementById("txtrate").value;
                    var taxDesc = document.getElementById("taxDesc").value;
                    if (txtrate != '') {
                        $.ajax({
                            url: "<?php echo base_url("Purches_requsisition_Control/savetaxCodePopup"); ?>",
                            type: 'POST',
                            data: {
                                "txCode": txCode,
                                "txtrate": txtrate,
                                "taxDesc": taxDesc,
                            },
                            success: function (data) {
                                //                                alert(data);
                                if (data == 'TRUE') {

                                    document.getElementById('lblTaxCodeDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('lblTaxCodeDetails').style.color = "Lime";
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    if (txCode == 'NBT') {
                                        var mySelect = document.getElementById('nbt'),
                                                newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = txtrate;
                                        }
                                        else
                                        {
                                            newOption.innerText = txtrate;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("modtxCode").value = '';
                                        document.getElementById("txtrate").value = '';
                                        document.getElementById("taxDesc").value = '';
                                        document.getElementById("nbt").value = txtrate;
                                        document.getElementById("vat").value = '';
                                    } else {
                                        var mySelect = document.getElementById('vat'),
                                                newOption = document.createElement('option');

                                        if (typeof newOption.innerText === 'undefined')
                                        {
                                            newOption.textContent = txtrate;
                                        }
                                        else
                                        {
                                            newOption.innerText = txtrate;
                                        }
                                        mySelect.appendChild(newOption);
                                        document.getElementById("modtxCode").value = '';
                                        document.getElementById("txtrate").value = '';
                                        document.getElementById("taxDesc").value = '';
                                        document.getElementById("vat").value = txtrate;
                                        document.getElementById("nbt").value = '';
                                    }


                                    //                                    var a = document.getElementById("lblErr");
                                    //                                    a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }
                                return;
                            }
                        });
                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('lblTaxCodeDetails').innerHTML = 'First Define rate.';
                        document.getElementById('lblTaxCodeDetails').style.color = "Red";
                    }
                }
                function saveSitePopup() {
                    var sitename = document.getElementById("sitename").value;// this is txtSite textbox value. 
                    var telophone = document.getElementById("telophone").value;//  
                    var siteadd = document.getElementById("siteadd").value;// . 
                    if (sitename != '') {
                        $.ajax({
                            url: "<?php echo base_url("Purches_requsisition_Control/saveSitePopup"); ?>",
                            type: 'POST',
                            data: {
                                "sitename": sitename,
                                "telophone": telophone,
                                "siteadd": siteadd,
                            },
                            success: function (data) {
                                //                                alert(data);
                                if (data == 'TRUE') {
                                    document.getElementById('lblsiteDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('lblsiteDetails').style.color = "Green";
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('site'),
                                            newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined')
                                    {
                                        newOption.textContent = sitename;
                                    }
                                    else
                                    {
                                        newOption.innerText = sitename;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("sitename").value = '';
                                    document.getElementById("telophone").value = '';
                                    document.getElementById("siteadd").value = '';
                                    document.getElementById("site").value = sitename;

                                    //                                    var a = document.getElementById("lblErr");
                                    //                                    a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }
                                return;
                            }
                        });
                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('lblsiteDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('lblsiteDetails').style.color = "Red";
                    }
                }
                function saveClassPopup() {
                    var classname = document.getElementById("class_name").value;
                    var desc = document.getElementById("desc").value;//   
                    if (classname != '') {
                        $.ajax({
                            url: "<?php echo base_url("Purches_requsisition_Control/saveClassPopup"); ?>",
                            type: 'POST',
                            data: {
                                "classname": classname,
                                "desc": desc,
                            },
                            success: function (data) {
                                //                                alert(data);
                                if (data == 'TRUE') {
                                    document.getElementById('lblClassDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('lblClassDetails').style.color = "Green";
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('class'),
                                            newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined')
                                    {
                                        newOption.textContent = classname;
                                    }
                                    else
                                    {
                                        newOption.innerText = classname;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("class_name").value = '';
                                    document.getElementById("desc").value = '';
                                    document.getElementById("class").value = classname;
                                } else {

                                }
                                return;
                            }
                        });
                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('lblClassDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('lblClassDetails').style.color = "Red";
                    }
                }
                function saveCheakByPopup() {
                    var txtCheckBy = document.getElementById("txtCheckBy").value;// this is txtByer textbox value. 
                    //                    document.getElementById('termsDetails').innerHTML = '';
                    if (txtCheckBy != '') {
                        $.ajax({
                            url: "<?php echo base_url("Purches_requsisition_Control/saveCheakByPopup"); ?>",
                            type: 'POST',
                            data: {
                                "txtCheckBy": txtCheckBy,
                            },
                            success: function (data) {
                                //                                alert(data);
                                if (data == 'TRUE') {
                                    document.getElementById('lblCheckByDetails').innerHTML = 'Data has been submitted!';
                                    document.getElementById('lblCheckByDetails').style.color = "Lime";
                                    //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                    var mySelect = document.getElementById('chackedBy'),
                                            newOption = document.createElement('option');

                                    if (typeof newOption.innerText === 'undefined')
                                    {
                                        newOption.textContent = txtCheckBy;
                                    }
                                    else
                                    {
                                        newOption.innerText = txtCheckBy;
                                    }
                                    mySelect.appendChild(newOption);
                                    document.getElementById("txtCheckBy").value = '';
                                    document.getElementById("chackedBy").value = txtCheckBy;

                                    //                                    var a = document.getElementById("lblErr");
                                    //                                    a.innerHTML = "This Account Name Allready Exist";
                                } else {

                                }
                                return;
                            }
                        });
                    } else {
                        //                        alert('name Requird...');
                        document.getElementById('lblCheckByDetails').innerHTML = 'First Enter Name.';
                        document.getElementById('lblCheckByDetails').style.color = "Red";
                    }
                }
//                var status1 ='true';
                function isCustomerExist() {
                    var cus = document.getElementById("customer_mod_txt").value;
                    $.ajax({
                        url: "<?php echo base_url("Invoice_model/cheakCustomerExistPopup"); ?>",
                        type: 'POST',
                        data: {
                            "cus": cus,
                        },
                        success: function (data) {
                            alert(data);
                            if (data == 'exist') {

                                document.getElementById('lblVenderListDetails').innerHTML = 'Customer name allready Exist';
                                document.getElementById('lblVenderListDetails').style.color = "Red";
                                return 'false';

                            } else {
                                return 'true';
                            }
                            return;
                        }
                    });
                }
                function saveVenderPopup(btnType) {
                    var cus = document.getElementById("customer_mod_txt").value;
                    var code = document.getElementById("code_md_txt").value;
                    var companyName = document.getElementById("companyName_md_txt").value;
                    var currency = document.getElementById("currency_md_txt").value;
                    var contact = document.getElementById("contact_md_txt").value;
                    var phone = document.getElementById("phone_md_txt").value;
                    var fax = document.getElementById("Fac_md_txt").value;
                    var email = document.getElementById("Email_md_txt").value;
                    var address = document.getElementById("address_mdtxt").value;
                    var terms = document.getElementById("mod_terms").value;
                    var vatNo = document.getElementById("vat_no").value;
                    var satNo = document.getElementById("sat_no").value;
                    var creadit_lim = document.getElementById("crid_lim").value;
                    
                    if (cus != '') {
//                        if (email != '') {
                        if (currency != '') {
                            if (status == 'exist') {
                                document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Vender already Exist Plsase Enter Another Name</span>';
                                document.getElementById('lblVenderListDetails').style.color = "Red";
                                $(".errorMsg").fadeOut(3000);
                            } else {
                                if (emailValid == 'not_valid') {
                                    document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter valid email</span>';
                                    document.getElementById('lblVenderListDetails').style.color = "Red";
                                    $(".errorMsg").fadeOut(3000);
                                    
                                } else {
                                    $.ajax({
                                        url: "<?php echo base_url("Invoice_control/saveCustomerPopup"); ?>",
                                        type: 'POST',
                                        data: {
                                            "cus": cus,
                                            "code": code,
                                            "companyName": companyName,
                                            "currency": currency,
                                            "contact": contact,
                                            "phone": phone,
                                            "fax": fax,
                                            "email": email,
                                            "address": address,
                                            "terms": terms,
//                                            "ref": ref,
                                            "vatNo": vatNo,
                                            "satNo": satNo,
                                            "creadit_lim": creadit_lim,
                                        },
                                        success: function (data) {
                                            //                                alert(data);
                                            if (data == 'TRUE') {
                                                document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Data has been submitted!</span>';
                                                document.getElementById('lblVenderListDetails').style.color = "Green";
                                                $(".errorMsg").fadeOut(3000);
                                                //                                    document.getElementById('termsDetails').innerHtml = 'Successfully Insert.';
                                                var mySelect = document.getElementById('venName'); // form Customer Combo box
                                                var adrs = document.getElementById('address'); // form Customer Combo box
                                                newOption = document.createElement('option');
                                                AddressnewOption = document.createElement('option');
//                                                            AddressnewOption = document.createElement('option');
                                                
                                                if (typeof newOption.innerText === 'undefined')
                                                {
                                                    newOption.textContent = cus;
                                                }
                                                else
                                                {
                                                    newOption.innerText = cus;
                                                }
                                                if (typeof AddressnewOption.innerText === 'undefined')
                                                {
                                                    AddressnewOption.textContent = address;
                                                }
                                                else
                                                {
                                                    AddressnewOption.innerText = address;
                                                }
                                                
                                                mySelect.appendChild(newOption);
                                                adrs.appendChild(AddressnewOption);
                                                document.getElementById("vendormod").reset();
                                                document.getElementById('venName').value = cus;
                                                document.getElementById('address').value = address;
                                                document.getElementById('currency').value = currency;
                                                getCurrencyRate(currency);
                                                
                                                if (btnType === 'save&Close') {
                                                    $('#venderModal').modal('hide');
                                                }
                                                
                                                
                                            } else {
                                                document.getElementById("vendormod").reset();
                                                
                                            }
                                            return;
                                        }
                                    });
                                }
                            }
                        } else {
                            document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Select Currency</span>';
                            document.getElementById('lblVenderListDetails').style.color = "Red";
                            $(".errorMsg").fadeOut(3000);
                            
                        }
//                        } else {
//                            document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Email</span>';
//                            document.getElementById('lblVenderListDetails').style.color = "Red";
//                            $(".errorMsg").fadeOut(3000);
//                        }
                    } else {  
                        document.getElementById('lblVenderListDetails').innerHTML = '<span class="errorMsg">Please Enter Customer name</span>';
                        document.getElementById('lblVenderListDetails').style.color = "Red";
                        $(".errorMsg").fadeOut(3000);
                    }
                }
                function dasableciescape() {
                    $(".cols").collapsible({
                        disabled: true
                    });
                }
                function checkEmptyFielss() {
                    var status = 'false';
                    if(validateDate()){
                        
        }else{
            return false;
        }
                    var tableSize = $('#my_data_table_3invoice tbody tr').length;

                    for (var i = 0; i < tableSize; i++) {
                        var qty = $('#qty_txt' + i).val();
                        var onHand = Math.floor($('#onHand_txt' + i).val());
                        if (document.getElementById('venName').value == "") {
                            alert('Please Select Customer');
                            return false;

                        } else {
                            if (document.getElementById('cmbAccount').value == "") {
                                alert('Please Select Account');
                                return false;

                            } else {

                                if (document.getElementById('itemCode_se' + i).value != "")
                                {
                                    var itm_typ = $('#itm_type_txt' + i).val();
                                    if (itm_typ === 'Inventory Part' || itm_typ === 'Assemble') {
                                     
                                            if (document.getElementById('site_se' + i).value == "") {
//                                                alert('Please Select Site');
//                                                return true;
                                                status = 'true';
                                            } else {
                                                status = 'true';
                                            }
                                        

                                    } else {

                                        if (document.getElementById('site_se' + i).value == "") {
//                                            alert('Please Select Site');
//                                            return true;
//                                            status = 'false';
                                        } else {
                                            status = 'true';
                                        }

                                    }


                                } else {
                                    continue;
                                }


                            }
                        }

                    }
                    if (status == 'true') {
//                        alert('insert data');
                    } else {
                        alert('Add at least one item to save');
                        return false;
                    }
                }
                function addNewOredrBy() {
                    if ($("#orderBy :selected").text() == 'Add New') {
                        document.getElementById('lblorderDetails').innerHTML = '';
                        $('#orderByModal').modal('show');
                    }
                }
                function addNewCheckBy() {
                    if ($("#chackedBy :selected").text() == 'Add New') {
                        document.getElementById('lblCheckByDetails').innerHTML = '';
                        $('#checkByModal').modal('show');
                    }
                }
                function addNewByear() {
                    if ($("#byer :selected").text() == 'Add New') {
                        document.getElementById('lblByerDetails').innerHTML = '';
                        $('#ByerModal').modal('show');
                    }
                }
                function addNewSite() {
                    if ($("#site :selected").text() == 'Add New') {
                        document.getElementById('lblsiteDetails').innerHTML = '';
                        $('#sitesModal').modal('show');
                    }
//                    var tableSize = $('#my_data_table_3 tbody tr').length;
////                    vat site=$("#site :selected").value ;
//                    vat site=document.getElementById('site_se'+i).value ;
//                    vat site1=site.options[site.selectedIndex].value;
//                    alert(site1);
//                    
//                    for (var i = 0; i < tableSize; i++) {
//                    var objDDl = document.getElementById('itemCode_se' + i);
//                        
//                        if (objDDl.options[objDDl.selectedIndex].value != "")
//                        {
//                            document.getElementById('site_se' + i).value=site;
//                        }else {
//                            continue;
//                        }

//                    }
//                    alert(tableSize);
//----------------------------------------------------------------------------------

                }
                function addShipVia() {
                    if ($("#shipVia :selected").text() == 'Add New') {
                        document.getElementById('lblShipViaDetails').innerHTML = '';
                        $('#shipViaModal').modal('show');
                    }
                }
                function addTerms() {
                    if ($("#terms :selected").text() == 'Add New') {
                        document.getElementById('termsDetails').innerHTML = '';
                        $('#termsModal').modal('show');
                    }
                }
                function addTerms_mod() {
                    if ($("#mod_terms :selected").text() == 'Add New') {
                        document.getElementById('termsDetails').innerHTML = '';
                        $('#termsModal').modal('show');
                    }
                }
                function addJobNo() {
                    if ($("#jobNo :selected").text() == 'Add New') {
                        document.getElementById('lbljobNoDetails').innerHTML = '';
                        $('#jobNoModal').modal('show');
                    }
                }
                function addNewNBT() {
                    if ($("#nbt :selected").text() == 'Add New') {
                        document.getElementById('lblTaxCodeDetails').innerHTML = '';
                        $('#taxCodeModal').modal('show');
                    }
                }
                function addNewVAT() {
                    if ($("#vat :selected").text() == 'Add New') {
                        document.getElementById('lblTaxCodeDetails').innerHTML = '';
                        $('#taxCodeModal').modal('show');
                    }
                }
                function addNewVender() {
                    if ($("#venName :selected").text() == 'Add New') {
                        document.getElementById('lblVenderListDetails').innerHTML = '';
                        $('#venderModal').modal('show');
                    }
                    getUserOtherDetails();
//                    getRate();
                }
                function addNewClass() {
                    if ($("#class :selected").text() == 'Add New') {
                        document.getElementById('lblClassDetails').innerHTML = '';
                        $('#ClassModal').modal('show');
                    }
                }


                function setItem(no) {
                    $.ajax({
                        url: '<?php echo base_url("Purches_requsisition_Control/getItemComboWithSpace"); ?>',
                        type: 'POST',
                        data: {
                        },
                        success: function (data) {
                            var words = 0;
                            var json_value = JSON.parse(data);
                            var str = "<option value=''></option>";
                            for (var i = 0; i < json_value.length; i++) {
                                var value = json_value[i].subName2;
                                words = value.split(":").length;
                                var count = parseFloat(words) - 1;
                                switch (count) {
                                    case 0:
                                        str += "<option value='" + json_value[i].subName2 + "'>" + json_value[i].subName + "</option> ";
                                        break;
                                    case 1:
                                        str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;' + json_value[i].subName + "</option> ";
                                        break;
                                    case 2:
                                        str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                                        break;
                                    case 3:
                                        str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                                        break;
                                    case 4:
                                        str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                                        break;
                                    case 5:
                                        str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                                        break;
                                    case 6:
                                        str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                                        break;
                                    case 7:
                                        str += "<option value='" + json_value[i].subName2 + "'>" + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + json_value[i].subName + "</option> ";
                                        break;
                                }
                            }
                            $("#itemCode_se" + no).html(str);
//                                    $(".items" + no).html(str);
                        }
                    });
                }
                function getUserOtherDetails() {
                    if ($("#venName :selected").text() !== 'Add New' && $("#venName :selected").text() !== '') {
                        var user = document.getElementById('venName').value;
//                    var currncy= document.getElementById('currency').value;
//                    $currncy = $this->input->post('currncy');
//                    alert(user);
                        $.ajax({
                            url: '<?php echo base_url("Invoice_control/getUserOtherDetails"); ?>',
                            type: 'POST',
                            data: {
                                "user": user,
//                            "currncy":currncy,
                            },
                            success: function (data) {
                                var json_value = JSON.parse(data);
//                            alert(json_value[2][0]);
                                document.getElementById('address').value = json_value[0][0]['address'];
                                document.getElementById('currency').value = json_value[1][0]['carancy'];
//                            var rate=;
                                document.getElementById('rate').value = json_value[1][0]['rate'];
                            }
                        });
//                    getRate();
                    }
                }
                function getDataTblOtherDetails(no) {
                    var cmbSelectVal = document.getElementById('itemCode_se' + no).value;
                    getOnHandValue(cmbSelectVal, no);
                    $.ajax({
                        url: '<?php echo base_url("Purches_requsisition_Control/getDataTblOtherDetails"); ?>',
                        type: 'POST',
                        data: {
                            "cmbSelectVal": cmbSelectVal,
                        },
                        success: function (data) {
                            var json_value = JSON.parse(data);
                            document.getElementById('rate_txt' + no).value = json_value[0]['tax_rate'];
                            document.getElementById('class_se' + no).value = json_value[0]['class'];
                            document.getElementById('site_se' + no).value = json_value[0]['site'];
                            document.getElementById('qty_txt' + no).value = 1;

//                            document.getElementById('onHand_txt' + no).value = parseFloat(json_value[0]['onHand']).toFixed(2);
//                            document.getElementById('onHand_txt' + no).value = json_value[0]['onHand'];
                            document.getElementById('desc_td' + no).value = json_value[0]['perDescription'];
                            document.getElementById('discount_td' + no).value = json_value[0]['discount'];
                            document.getElementById('itm_type_txt' + no).value = json_value[0]['itemType'];
                            tblFooterDetails();
                            calcAmount(no);
                        }
                    });
                    return;
                }
                function  getOnHandValue(cmbSelectVal, no) {
                    $.ajax({
                        url: '<?php echo base_url("Invoice_control/getOnHand"); ?>',
                        type: 'POST',
                        data: {
                            "cmbSelectVal": cmbSelectVal,
                        },
                        success: function (data) {
//                            alert(data);
                            var json_value = JSON.parse(data);
                            document.getElementById('onHand_txt' + no).value = parseFloat(json_value[0]['on_hand']).toFixed(2);
                        }
                    });

                }
                var qty;
                function calcAmount(no) {
                    var qty = $('#qty_txt' + no).val();
                    var rate = $('#rate_txt' + no).val();
                    
                    rate= parseFloat(rate.replace(/[^0-9-.]/g, ''));
                    
                    var onHand = Math.floor($('#onHand_txt' + no).val());//Math.floor remove the TWO Decimal point.
//                    alert(onHand);
                    var itm_typ = $('#itm_type_txt' + no).val();
                    if (itm_typ === 'Inventory Part' || itm_typ === 'Assemble') {
                       
                            var res = qty * rate;
                            res = parseFloat(res).toFixed(2);
                            res=accounting.formatNumber(res, 2, ",");
                            $('#amount_txt' + no).val(res);
                            tblFooterDetails();
                            calcTotol(no);
                            footerTotAmount();
                            footerDiscount();
                        

                    } else {
                        var res = qty * rate;
                        res = parseFloat(res).toFixed(2);
                        res=accounting.formatNumber(res, 2, ",");
                        $('#amount_txt' + no).val(res);
                        tblFooterDetails();
                        calcTotol(no);
                        footerTotAmount();
                        footerDiscount();
                    }
                }
//                function calcAmount(no) {
//                    var qty = $('#qty_txt' + no).val();
//                    var onHand = $('#onHand_txt' + no).val();
//                    if (qty <= onHand) {
//
//                    } else {
//                        alert('You don\'t have sufficient QTY on hand to sell item(s)')
//                    }
////                    res = parseFloat(res).toFixed(2);
////                    $('#amount_txt' + no).val(res);
////                    tblFooterDetails();
////                    calcTotol(no);
////                    footerTotAmount();
////                    footerDiscount();
//                }
                var qty;
                var amo;
                var totqty;
                var rate;
                function calcRate(no) {
                    amo = $('#amount_txt' + no).val();
                    qty = $('#qty_txt' + no).val();
                    rate = amo / qty;
                    var ratedesiml = parseFloat(rate).toFixed(2);
                    //                  va
                    $('#rate_txt' + no).val(ratedesiml);

                    tblFooterDetails();
                    calcTotol(no);
                    footerTotAmount();
                    footerDiscount();
                }
                function footerDiscount() {
                    var discount = 0;
                    var tableSize = $('#my_data_table_3invoice tbody tr').length;
                    //                    alert(tableSize);
                    for ($i = 0; $i < tableSize; $i++) {
                        var totDidc = document.getElementById('discount_td' + $i).value;
                        if (totDidc != '') {
                            discount += parseFloat(totDidc.replace(/[^0-9-.]/g, ''));
                        } else {
                            continue;
                        }
                    }
                    $('#discount').val(discount.toLocaleString('en-US', {minimumFractionDigits: 2}));
                }

                function calculateDiscount(no) {
                    var amount = $('#amount_txt' + no).val();
                    var disRate = $('#discountRate_txt' + no).val();
                    var prsentage = disRate / 100;
                    amount= parseFloat(amount.replace(/[^0-9-.]/g, ''));
                    disRate= parseFloat(disRate.replace(/[^0-9-.]/g, ''));
                    var res = amount * prsentage;
                    document.getElementById('discount_td' + no).value = res;
                    calcTotol(no);
                    footerTotAmount();
                    footerDiscount();
                }
                function calcTotol(no) {
                    var amount = $('#amount_txt' + no).val();
                    var discount = document.getElementById('discount_td' + no).value;
                    amount= parseFloat(amount.replace(/[^0-9-.]/g, ''));
                    discount= parseFloat(discount.replace(/[^0-9-.]/g, ''));
                    var res = amount - discount;
                    document.getElementById('totAmout_td' + no).value = res.toLocaleString('en-US', {minimumFractionDigits: 2});
                }
                function footerTotAmount() {
                    var total = 0;
                    var tableSize = $('#my_data_table_3invoice tbody tr').length;
                    //                    alert(tableSize);
                    for ($i = 0; $i < tableSize; $i++) {
                        var totAmout = document.getElementById('totAmout_td' + $i).value;
                        totAmout= parseFloat(totAmout.replace(/[^0-9-.]/g, ''));
                        if (totAmout >0) {
                        
                        
                            total +=totAmout;
                        } else {
                            continue;
                        }
                    }
                    $('#totAmount').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
                    $('#subTot').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
                    $('#txtTot').val(total.toLocaleString('en-US', {minimumFractionDigits: 2}));
                    $('#txtVat').val('0.00');
                    $('#txtNbt').val('0.00');
                    tblFooterDetails();
                }

                //                var totAmo=$('#totAmount').text();
                function calculateNbt() {
                    var totAmo = document.getElementById('totAmount').value;
                    //                    alert(totAmo);
                    var tot = parseFloat(totAmo.replace(/[^0-9-.]/g, ''));
                    var nbtPrsent = $('#nbt').val();
                    var prsrntage = nbtPrsent / 100;
                    var nbt = tot * prsrntage;
                    $('#txtNbt').val(nbt.toFixed(2));
                    $('#nbtTotal').val(nbt.toFixed(2));
                    var subTot = nbt + tot;
                    $('#subTot').val(subTot.toFixed(2));
                    calculateVat();
                    addNewNBT();
                }
                function calculateVat() {
                    var subtot = document.getElementById('subTot').value;
                    var tot = parseFloat(subtot.replace(/[^0-9-.]/g, ''));
                    //                    alert(tot);
                    var vatPrsent = $('#vat').val();
                    var prsrntage = vatPrsent / 100;
                    var vat = tot * prsrntage;
                    $('#txtVat').val(vat.toFixed(2));
                    $('#vatAmount').val(vat.toFixed(2));
                    var vatTot = vat + tot;
                    $('#txtTot').val(vatTot.toFixed(2));
                    addNewVAT();
                }




                var item_row = $('#my_data_table_3invoice tbody tr').length;
                $('#addLines').click(function () {
                    item_row++;
                    var table = document.getElementById("my_data_table_3invoice");
                    var row = table.insertRow(item_row);
                    //                    row.setAttribute("class", "gradeX", 0);
                    var cell1 = row.insertCell(0);
                    var cell2 = row.insertCell(1);
                    cell2.id = 'desc_t' + (item_row - 1);
                    var cell3 = row.insertCell(2);
                    var cell4 = row.insertCell(3);
                    var cell5 = row.insertCell(4);
                    var cell6 = row.insertCell(5);
                    var cell7 = row.insertCell(6);
                    var cell8 = row.insertCell(7);
                    cell8.id = 'discount_t' + (item_row - 1);
                    var cell9 = row.insertCell(8);
                    cell9.id = 'totAmout_t' + (item_row - 1);
                    var cell10 = row.insertCell(9);
                    var cell11 = row.insertCell(10);
                    var cell12 = row.insertCell(11);
                    var cell13 = row.insertCell(12);
                    var cell14 = row.insertCell(13);
                    cell14.id = 'itm_type_td' + (item_row - 1);
					
					
					<?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> 
                            cell7.hidden=true;
                                <?php }?>
                     <?php if($cusHList[0]->discount=="1"){ ?><?php }else{?> 
                            cell8.hidden=true;
                                <?php }?>
                     <?php if($cusHList[0]->class=="1"){ ?><?php }else{?> 
                            cell10.hidden=true;
                                <?php }?>
                     <?php if($cusHList[0]->site=="1"){ ?><?php }else{?> 
                            cell11.hidden=true;
                                <?php }?>
                     <?php if($cusHList[0]->unit=="1"){ ?><?php }else{?> 
                            cell12.hidden=true;
                                <?php }?>
					
					
                    cell1.innerHTML = "<select name='itemCode_se" + (item_row - 1) + "'  class='form-control-sm items' id='itemCode_se" + (item_row - 1) + "'   style='width: 125px' onfocus='setItem(" + (item_row - 1) + ")' onchange='getDataTblOtherDetails(" + (item_row - 1) + ");tblFooterDetails();' ><option></option><?php
//                                                $item = $itemCmbData['rowCount'];
//                                                for ($j = 0; $j < $item; $j++) {
                                                    ?><option value='<?php // echo $itemCmbData[$j]['value'];                                                                                ?>'><?php // echo $itemCmbData[$j]['text'];                                                                                ?></option><?PHP // }                                                                                ?> </select>";
                    cell2.innerHTML = "<textarea id='desc_td" + (item_row - 1) + "'  name='desc_td" + (item_row - 1) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9'  ></textarea>";
                    cell3.innerHTML = "<input type='number' min='0.001' step='0.001'  class='form-control-sm' name='qty_txt" + (item_row - 1) + "' id='qty_txt" + (item_row - 1) + "' style='width: 65px;text-align: center;' onchange='calcAmount(" + (item_row - 1) + ")' >";
                    cell4.innerHTML = "<input type='text' class='form-control-sm' name='onHand_txt" + (item_row - 1) + "' id='onHand_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' >";
                    cell5.innerHTML = "<input type='number' min='0' step='0.01' class='form-control-sm' name='rate_txt" + (item_row - 1) + "' id='rate_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' onchange='calcAmount(" + (item_row - 1) + ")'>";
                    cell6.innerHTML = "<input type='text' class='form-control-sm' name='amount_txt" + (item_row - 1) + "' id='amount_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' onchange='calcRate(" + (item_row - 1) + ")'>";
                    cell7.innerHTML = "<input type='number' min='0' step='0.01'  class='form-control-sm' name='discountRate_txt" + (item_row - 1) + "' id='discountRate_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' onchange='calculateDiscount(" + (item_row - 1) + ")'>";
                    cell8.innerHTML = "<input type='text' class='form-control-sm' name='discount_td" + (item_row - 1) + "' id='discount_td" + (item_row - 1) + "' style='width: 75px;text-align: right;' > ";
                    cell9.innerHTML = "<input type='text' class='form-control-sm' name='totAmout_td" + (item_row - 1) + "' id='totAmout_td" + (item_row - 1) + "' style='width: 100px;text-align: right;' onchange='calcAmount(" + (item_row - 1) + ")' >";
                    cell10.innerHTML = "<select name='class_se" + (item_row - 1) + "' class='form-control-sm ab' id='class_se" + (item_row - 1) + "'  style='width: 100px' > <?php foreach ($classList as $row) { ?><option value='<?PHP echo $row->className ?>'><?PHP echo $row->className ?></option><?PHP } ?></select>";
                    cell11.innerHTML = "<select name='site_se" + (item_row - 1) + "' class='form-control-sm ab' id='site_se" + (item_row - 1) + "'  style='width: 100px' > <option><?PHP foreach ($siteList as $row) { ?> <option value='<?PHP echo $row->siteName ?>'><?PHP echo $row->siteName ?></option><?PHP } ?> </option> </select>";
                    cell12.innerHTML = "<select name='unit_se" + (item_row - 1) + "' class='form-control-sm ab' id='unit_se" + (item_row - 1) + "'  style='width: 50px' > <option><?PHP foreach ($unitList as $row) { ?> <option value='<?PHP echo $row->unitName ?>'><?PHP echo $row->unitName ?></option><?PHP } ?> </option> </select>";
                    cell13.innerHTML = "<td class='text-blue text-right'> <button type='button'onclick='deleteTableRow(" + item_row + ")'; ><i class='fa fa-trash fa-lg text-blue text-right'> </i></button></td>";
                    cell14.innerHTML = "<input type='text' class='form-control-sm' name='itm_type_txt" + (item_row - 1) + "' id='itm_type_txt" + (item_row - 1) + "' style='width: 75px;text-align: right;' >";
                    $('#rowCount').val(item_row);
                });
                function refreshPage() {
                    window.parent.location = window.parent.location.href;
                }
                function deleteTableRow(num) {
//                            alert(num);
//                    if (num < 3) {
                        document.getElementById('itemCode_se' + num).value = '';
                        document.getElementById('desc_td' + num).value = '';
                        document.getElementById('qty_txt' + num).value = '';
                        document.getElementById('rate_txt' + num).value = '';
                        document.getElementById('amount_txt' + num).value = '';
                        document.getElementById('discountRate_txt' + num).value = '';
                        document.getElementById('discount_td' + num).value = '';
                        document.getElementById('totAmout_td' + num).value = '';
                        document.getElementById('class_se' + num).value = '';
                        document.getElementById('site_se' + num).value = '';
                        document.getElementById('unit_se' + num).value = '';
                        
                         tblFooterDetails();
                    footerTotAmount();
                    calculateNbt();
                    footerDiscount();


//                    } else {
//                        document.getElementById("my_data_table_3invoice").deleteRow(+num);
//                        item_row--;
//                        $('#rowCount').val(item_row);
//                    }
                }
                function tblFooterDetails() {
                    var qty = 0;
                    var amount = 0;
                    var v2 = 0;
                    var tableSize = $('#my_data_table_3invoice tbody tr').length;
                    for ($i = 0; $i < tableSize; $i++) {
                        if ($('#itemCode_se' + $i).val() != '') {
                            var val1 = $('#qty_txt' + $i).val();
                            var amount1 = $('#amount_txt' + $i).val();
                            if(amount1!=""){
                             amount1= parseFloat(amount1.replace(/[^0-9-.]/g, ''));
                            amount += parseFloat(amount1);
                            }
                            if(val1!=""){
                                
                             val1= parseFloat(val1.replace(/[^0-9-.]/g, ''));
                            qty += parseFloat(val1);
                            }
                        } else {
                            continue;
                        }
                    }
                    $('#qty').val(qty);
                    $('#amount').val(amount.toLocaleString('en-US', {minimumFractionDigits: 2}));
                }
                function footerTxtZero() {
                    $('#txtVat').val('0.00');
                    $('#txtNbt').val('0.00');
                    $('#subTot').val('0.00');
                    $('#txtTot').val('0.00');
                    $('#totAmount').val('0.00');
                }
                function totalNBT() {

                    var nbtTot = document.getElementById('txtNbt').value;
                    alert(nbtTot);
                    $('#nbtTotal').val(nbtTot);
                }
                function viewComfirmUpdate(){
                    $('#update_comferm').modal('show');
                }
                function clearAddNewText(feild) {
        if (document.getElementById(feild).value =='AddNew') {
            document.getElementById(feild).value = '';
            document.getElementById(feild).text = '';
            
        }
    }
            </script>


            <!--*************************end of creating your amazing application!********************-->
        </div><!-- /.box-body -->
        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->
</div> <!--/.box  comment By Dilan-->

</section><!-- /.content -->
</div> 
<!--/.content-wrapper--> 


    <script>
    var lockdate="";
    var locked="";
    
    <?php if(isset($this->lockeddate[0])){
      echo "lockdate='".$this->lockeddate[0]->lockdate."';";  
      echo "locked='".$this->lockeddate[0]->status."';";  
    }
    ?>
                                        
    function validateDate(){
        var date=document.getElementById("date").value;
        if(date<lockdate && locked==1){
             $("#errorModal2").modal("show");
              document.getElementById("errormodal2").innerHTML     ="Period Locked. Changes prior to and including "+lockdate+" are not permitted";
            
            return false;
        }else{
            return true;
        }
        
    }
                                    </script>
                                                                                                    <div id="errorModal2" class="modal fade" role="dialog" >
  <div class="modal-dialog" style="border:8px solid #222d32;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Validation Error</h4>
      </div>
      <div class="modal-body" id="errormodal2" style="text-align: center;">
        <p></p>
      </div>
      <div class="modal-footer">
          <center><button type="button" class="btn btn-info" data-dismiss="modal">OK</button></center>
      </div>
    </div>

  </div>
                                                                                                    </div>
                                    
                                    
 <div id="approveModall" class="modal fade" role="dialog" >
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;" >
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Are you sure you want to delete?</h4>
            </div>
            <div class="modal-body" id="errormodal" style="text-align: left;">
                <p>Clicking YES will delete this transaction permanently.</p>
            </div>
            <div class="modal-footer">
                <center><a href="<?php echo base_url('customer_controll/dispatch_note_controll/Delete/')."/".$get_invoice1_header[0]->id;  ?>" ><button type="button" class="btn btn-danger" >YES</button></a>&nbsp;&nbsp;&nbsp;&nbsp;<button type="button" class="btn btn-info" data-dismiss="modal">NO</button></center>
            </div>
        </div>

    </div>
</div>