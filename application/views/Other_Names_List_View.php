<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    
    <section class="content-header" style="padding-top: 0px;">
        <div class="col-sm-6" style="padding-left: 0px;">
            <h1 style="font-size: 24px;margin-top: 15px;margin-bottom: 0px;">
                <i class="fa fa-map-marker"></i> 
                Other Name List
            </h1>
        </div>
        <div class="col-sm-6" style="padding-right: 0px; margin-top:10px;margin-bottom:10px;padding-right: 30px;">
            <span class="pull-right">
                <a href="<?php echo base_url('Other_names_controll/LoadOtherNamesView'); ?>" class="btn list-create-btn new-btn btn-flat pull-right" style="border-radius: 4px">Create Other Name</a>
            </span>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->
        <div class="">
        <?php
            $success_msg = $this->session->flashdata('success_msg');
            if (!empty($success_msg)) {
                ?>
                <h5 class=" box-title col-sm-11" id="success_flsh">
                    <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                        <i class="fa fa-thumbs-o-up fa-fw"></i>
                        <?php echo $this->session->flashdata('success_msg'); ?>
                    </div>
                </h5>
                <?php
                $this->session->set_flashdata("success_msg", "");
            }
            ?>
            <?php
            $error_msg = $this->session->flashdata('error_msg');
            if (!empty($error_msg)) {
                ?>
                <h5 class=" box-title col-sm-11">
                    <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                        <i class="fa fa-thumbs-o-down fa-fw"></i>
                        <?php echo $this->session->flashdata('error_msg'); ?>
                    </div>
                </h5>
                <?php
                $this->session->set_flashdata("error_msg", "");
            }
            ?>

            <script>

                setInterval(function(){
                    $('#success_flsh').fadeOut('slow');
                }, 2500);

            </script>

            <div class="">

                <div class="box box-primary col-sm-12 animated zoomIn" style="padding-top: 14px;padding-bottom: 10px;">
            
                    <div class="">
                     <div class="col-sm-12">                            
                            <table id="otherNameTbl" name="customer_list" class="table table-bordered table-striped table-hover table-responsive ">
                               
                                <thead style="background-color: white;">
                                    <tr>
                                        <th class="text-center">Code</th>
                                        <th class="text-center">Name</th>
                                        <th style="text-align:center;width:50px">Action </th>
                                    </tr>
                                </thead> 
                                <tbody>
                                    <?php
                                    if (!empty($list)) {
                                        foreach ($list as $list_item) {
                                            ?>
                                            <tr>
                                                <td class="text-left"><?php echo $list_item->code;?></td>
                                                <td> <?php echo $list_item->name; ?></td>                                                                                        
                                                <td class="text-blue text-center">                                        
                                                    <a type="button" href="<?php echo base_url('Other_names_controll/selectUpdate').'/'.$list_item->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                  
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

                         ////===change dataTable entries to custom name===/////
                         $('#otherNameTbl').dataTable({
                             "oLanguage": {
                                 "sLengthMenu": "Show _MENU_ Names",
                             }
                         });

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


            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->

<script>
$(document).ready(function () {             
  $('.dataTables_filter input[type="search"]').css(
     {'width':'200px','display':'inline-block'}
  );
});
</script>