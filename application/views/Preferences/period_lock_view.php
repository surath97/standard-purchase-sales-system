<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-bars"></i>
            Period Lock.
            <!--<small>it all starts here</small>-->
        </h1>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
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
                <!--<i class="fa  fa-map-marker fa-fw"></i> Area List-->
                    <br>
                </h5>
                <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                </div>
            </div>
            <div class="box-body well">

            <form action="<?php echo base_url("Period_lock_control/SubmitForm"); ?>" method="post">
                
                <div class="form-group-sm row col-sm-5">
                                <label for="deliverTo" class="control-label">Lock a period to prevent further changed&nbsp;</label>

                                <input class="" name="plOnOff" id="plOnOff" type="checkbox" <?php if(isset($lock[0])){ if($lock[0]->status==1){echo "checked";}}?>>
                                &nbsp;&nbsp;&nbsp;<i class="fa fa-info btn btn-primary" onclick="$('#infoModal').modal('show');"></i>
                </div><br/><br/>
                <div class="form-group-sm col-sm-12 row"></div>
                <div class="form-group-sm col-sm-5 row">
              
                                            <label for="from" class="control-label"> Lock Period End Date: &nbsp;
                                                <!--<span style="color:red;" >*</span>-->
                                            </label>
                </div><div class="col-sm-12"></div><div class="form-group-sm col-sm-5 row">
                                                <div class=" input-group">
                                                    <input class="form-control date-picker required" autocomplete="off"   value=" <?php if(isset($lock[0])){ if($lock[0]->status==1){echo $lock[0]->lockdate;}else{echo date('Y-m-d');}} ?>" data-date-format="yyyy-mm-dd" name="from" id="from" placeholder="" type="text">
                                                    <div class="input-group-addon">
                                                        <i class="fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                                                                      
                                        </div>
                              
                        
                <div class="form-group-sm col-sm-2 row"></div>
              
                <br/><br/><br/><br/><br/><br/>
               
                <div class="form-group-sm col-sm-12 row">
                
                                <button type="submit" value="sv_nw" name="save_new" class="btn btn-info pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>Save &amp; Close</button>
                
                </div>
            </form>
            </div>
        </div>
</div>

<script>
    $(document).ready(function(){
                        $('#my_data_table_4').DataTable();                      
                    });
   
   function toggleShow(){
       $("#fixedp").toggle();
       $("#peritem").toggle();
       
   }
    </script>
    
<div id="infoModal" class="modal fade" role="dialog" >
  <div class="modal-dialog" style="border:8px solid #222d32;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header " style="background:#222d32;color:white;" >
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Period Locking</h4>
      </div>
      <div class="modal-body" id="errormodal" style="">
        <p>Period locking allows you to protect your accounting data to prevent accidental or unexpected changed. This is commonly used when records up to a particular point in time have been verified, Such as the end of the fiscal year. A user can lock the data to ensure that the records won't change for all the dates up to the including end of fiscal year date.
</p><br/><p>Period locking ensures data accuracy and prevents user from spending countless hours in locating a record that has been added. edited, or removed in error after a period is closed. It provides accountants and bookkeeping professionals with confidence knowing that their clients are starting at a point in time that has good. clean data that matches their records.
</p>
      </div>
      <div class="modal-footer">
          <center><button type="button" class="btn btn-info" data-dismiss="modal">OK</button></center>
      </div>
    </div>

  </div>
    </div>