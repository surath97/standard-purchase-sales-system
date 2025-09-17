<style>
    .form-control:not(select) {
    width: 200px !important;
}
.box.box-primary {
    border-top-color: #3c8dbc;
    margin-top: 10px;
}
.content-header {
    position: relative;
    padding: 10px 10px 0 10px;
}
.btn-success {
    background-color: #00a65a;
    border-color: #008d4c;
    margin-right: 20px;
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <!-- <section class="content-header">
        <h1>
            <i class="fa fa-bars"></i>
            GRN Approval
            <small>it all starts here</small>
        </h1>
    </section> -->
    <form class="form-horizontal " action="<?php echo base_url('Approvals_controll/submitForm'); ?>" method="post" >
    <section class="content-header header-no-top-padding">

<div class="col-sm-12 no-padding header-new-parent" style="">
    <div class="col-sm-4  header-new-child" style='padding: 5px  5px 0px;'>
        <h1  class='heading-h1'>
            <i class="fa  fa-bars"></i>  GRN Approval
        </h1>
    </div>
    <div class="col-sm-8 header-new-child">
        <span class="pull-right">
        <!-- <form class="form-horizontal " action="<?php echo base_url('Approvals_controll/submitForm'); ?>" method="post" > -->
            <button type="submit"  value="grn" name="submit" class="btn btn-success pull-right "><i class="fa fa-arrow-circle-up"></i> Approved & Close</button>
    </div>
</div>

</section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <!-- <div class="box"> -->
            <!-- <div class="box-header with-border">
                <h5 class=" box-title col-sm-11">
                   
<i class="fa  fa-map-marker fa-fw"></i> Area List
                    <br>
                </h5>
                <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                </div>
            </div> -->

            <!-- <div class="box-body well"> -->

                <div class="box box-primary col-sm-12 animated zoomIn">
                    <!--                    <div class="box-header with-border">
                                            <h3 class="box-title"><i class="fa fa-table fa-fw"></i>Table</h3>
                                        </div> /.box-header -->

                   
                    <!-- <div class="panel panel-body "> -->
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
                             <br>
                            <!--</form>-->                   
                            <div class="col-sm-12 table-responsive">                            
                                <table id="my_data_table" name="my_data_table" class="table table-bordered table-striped table-hover  ">

                                    <thead style="background-color: white;">
                                        <tr>
                                            <th style="text-align: center;width:50px;">Number</th>
                                            <th style="text-align: center;width:50px;">Date</th>
                                            <th style="text-align:center ">Vendor Name</th>
                                            <th style="text-align: center">Amount</th>
                                            <th style="text-align: center">User</th>
                                            <th style="text-align: center;width:80px;">Approval  &nbsp;&nbsp; <input id="allcheckok" name="allcheckok" onclick="AllCheck();" type="checkbox" ></th>
                                            <th hidden="" style="text-align: center">Serial_NO </th>
                                            <th  style="text-align: center;width:50px;">Action </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        if (!empty($loadGrn)) {
                                            $rowID = 0;
//                                            $count = 0;
                                            foreach ($loadGrn as $list) {
                                                ?>
                                                <tr>
                                                    <td style="text-align: left"> <?php echo $list->serialNo; ?></td>
                                                    <td style="text-align: center"> <?php echo $list->date; ?></td>
                                                    <td style="text-align: left"> <?php echo $list->cusName; ?></td>
                                                    <td style="text-align: right"> <?php echo number_format($list->totalAmount4, '2', '.', ','); ?></td>
                                                    <td style="text-align: left"> <?php echo htmlentities($list->username); ?></td>
                                                    <td style="text-align: center"><input id="checkbox<?php echo $rowID ?>" name="checkbox<?php echo $rowID ?>" type="checkbox">&nbsp;&nbsp;</td>
                                                    <td hidden=""><input type="hidden" name="serial<?php echo $rowID ?>" value="<?php echo $list->serialNo; ?>" id="serial<?php echo $rowID ?>"> </td>
                                                    <td style='text-align:center;'><a href="<?php echo base_url();?>Grn_control/selectUpdate/<?php echo $list->id;?>" target="_blank"><i class="fa fa-hand-o-up "></i></a></td>
                                                </tr>
                                                <?php
                                                $rowID++;
//                                                $count++;
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                                <!-- <button type="submit" value="grn" name="submit" class="btn btn-success pull-right "><i class="fa fa-arrow-circle-up"></i> Approved & Close</button> -->
                            </div>
                            <input type="hidden" value="<?php echo count($loadGrn);?>" id="table_size" name="table_size" >
                            <!-- </div> -->
                        </div>
                   
                <!--*************************end of creating your amazing application!********************-->
            <!-- </div> -->
            <!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        <!-- </div> -->
        <!-- /.box -->

    </section><!-- /.content -->
    </form>  
</div> <!-- /.content-wrapper -->


<script>
                    $(document).ready(function () {
//                        var tableSize = $('#my_data_table tbody tr').length;
//                        document.getElementById('table_size').value = tableSize;
//                           alert(tableSize);
                    });

                    function set_Approval() {
                    }

                    function load_this_area(this_element) {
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
					
						function AllCheck(){
						  var tableSize = $('#my_data_table tbody tr').length;
						  if(document.getElementById("allcheckok").checked==true){
							   for(i=0;i<tableSize;i++){
							  document.getElementById("checkbox"+i).checked=true;
						  }
						
						  }else{
							   for(i=0;i<tableSize;i++){
							  document.getElementById("checkbox"+i).checked=false;
						  }
						
							  
						  }
						 
					}

                </script>