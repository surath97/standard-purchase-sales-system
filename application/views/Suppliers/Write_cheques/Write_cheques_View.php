<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            <i class="fa fa-bars"></i>
            Write Cheques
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

                <div class="box box-primary col-sm-12 animated zoomIn">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-table fa-fw"></i>Table</h3>
                    </div><!-- /.box-header -->
                    
                        <br>
                    <div class="panel panel-body well">
                        
                        <div class="col-sm-1 pull-right">
                     <a href="<?php echo base_url('Bank_con/Load_AddWriteChques_View'); ?>" class="btn btn-success pull-right btn-flat" >Create Write Cheque</a>
                    </div> 
                        <br>
                       
                        <br>
                        <hr>
                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
                        <div class="col-sm-12">                            
                            <table id="my_data_table" name="Bill_list" class="table table-bordered table-striped table-hover table-responsive ">
                               
                                <thead style="background-color: white;">
                                    <tr>
                                        <th style="text-align: center">Serial Number</th>
                                        <th style="text-align: center">vender Name</th>
                                        <th style="text-align: center">Amount</th>
                                       <th style="text-align: center">Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($writeChk)) {
                                        foreach ($writeChk as $list) {
                                            ?>
                                            <tr>
                                                <td> <?php echo $list->SerialNo; ?></td>
                                                <td> <?php echo $list->Name_Vendor; ?></td>
                                                <td style="text-align: right"> <?php echo  number_format( $list->Amount, '2', '.', ','); ?></td>
                                                                                         
                                                <td class="text-blue text-right">                                        
                                                    <a type="button" href="<?php echo base_url('Bank_con/SelectUpdate/')."/".$list->ID; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                    <!--<a type="button" href="<?php // echo base_url('Write_cheques_controll/selectUpdate').'/'.$list->ID; ?>"><i class="fa fa-hand-o-up "></i></a>-->
                                                    <!--<button type="button" onclick="load_this_area(this);"><i class="fa fa-hand-o-up "></i></button>-->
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
                     $(document).ready(function(){
                        $("input, textarea, select").click(
                            function (){
//                                alert("hi");
//                               alert ($(this).siblings('.validation_errors').html());
                               $(this).siblings('.validation_errors').remove('');
                               $(this).parent().siblings('.validation_errors').remove('');
                            }
                        );                        
                    });
                    
                function load_this_area(this_element){
//                    var id_areaList = $(this_element).closest('tr').find("td:first").html();
                    var id_areaList = $(this_element).closest('tr').find(':nth-child(1)').html(); 
                    var name = $(this_element).closest('tr').find(':nth-child(2)').html();
                    var description = $(this_element).closest('tr').find(':nth-child(3)').html();
                    var status = $(this_element).closest('tr').find(':nth-child(4)').html();
//                    alert (id_areaList +' - '+ name+' - '+description +' - '+status );
                          
                    $('#id_areaList').val(id_areaList);      
                    $('#name').val(name);      
                    $('#description').val(description);      
                }
                
                </script>


                <!--*************************end of creating your amazing application!********************-->
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->