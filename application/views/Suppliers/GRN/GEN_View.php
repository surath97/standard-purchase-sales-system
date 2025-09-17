<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-bars"></i>
            GRN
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

                <div class="box box-primary col-sm-12">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-table fa-fw"></i>  Table</h3>
                    </div><!-- /.box-header -->
                    
                        <br>
                    <div class="panel panel-body well">
                        
                        <div class="col-sm-1 pull-right">
                     <a href="<?php echo base_url('Grn_control/LoadAddNewGRNView'); ?>" class="btn btn-success pull-right " >Create GRN</a> 
                    </div> 
                        <br>
                       
                        <br>
<!--                        <br>-->
                        <hr>
                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
                        <div class="col-sm-12">                            
                            <table id="my_data_table" name="purches_requestion" class="table table-bordered table-striped table-hover table-responsive ">
                                
                                <thead style="background-color: white;">
                                    <tr>
                                        <th>Serial No</th>
                                        <th>Customer Name</th>
                                        <!--<th>user Name</th>-->
                                        <!--<th> Type</th>-->   
                                        <!--<th>Description</th>-->
                                         <th>Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($loadGrn)) {
                                        foreach ($loadGrn as $list) {
                                            ?>
                                            <tr>
                                                <td> <?php echo $list->serialNo; ?></td>
                                                <td><?php echo $list->cusName ?></td>
                                                <!--<td><?php // echo $list->username ?></td>-->
<!--                                                <td><?php // echo $list_pr->accountType ?></td>
                                                <td><?php // echo $list_pr->Description ?></td>-->
                                          
                                                <td class="text-blue text-right">                                        
                                                    <a type="button" href="<?php echo base_url('Grn_control/selectUpdate').'/'.$list->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                    
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <script>
                  
                </script>


            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->