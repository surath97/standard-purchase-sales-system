<style>
    .inactive-item-dt {
        background-color: #ffcccb;
    }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" style="min-height: 100vh;">
    <section class="content-header" style="padding-top: 0px;">
        <div class="col-sm-6" style="padding-left: 0px;">
            <h1 style="font-size: 24px;margin-top: 15px;margin-bottom: 0px;">
                <i class="fa fa-map-marker"></i> 
                Account List
            </h1>
        </div>
        <div class="col-sm-6" style="padding-right: 0px; margin-top:10px;margin-bottom:10px;padding-right: 30px;">
            <span class="pull-right">
                <a href="<?php echo base_url('Chatof_account_controll/LoadAddNewAccountView'); ?>" class="btn list-create-btn new-btn btn-flat pull-right" style="border-radius: 4px;">Create Account</a>
                <a data-export-url="<?php echo base_url();?>/Chatof_account_controll/get_data_to_export" data-preview-url="<?php echo base_url();?>/Chatof_account_controll/get_data_to_export_preview" class="btn excel-btn new-btn btn-flat showExportExcelPreview" style="margin-right: 0.5px;border-radius: 4px;"><i class="fa fa-file-excel-o"></i> Excel</a>
                <a data-export-url="<?php echo base_url();?>/Chatof_account_controll/get_data_to_export" data-preview-url="<?php echo base_url();?>/Chatof_account_controll/get_data_to_export_preview" class="btn pdf-btn new-btn btn-flat showExportPdfPreview" style="margin-right: 3px;border-radius: 4px;"><i class="fa fa-file-pdf-o"></i> PDF</a>
            </span>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">

        <!-- Default box -->           
        <?php
        $success_msg = $this->session->flashdata('success_msg');
        if (!empty($success_msg)) {
            ?>
            <h5 class=" box-title col-sm-11">
                <div class="alert alert-info information col-sm-10" id="success_flsh" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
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
    
        <div class="box box-primary col-sm-12 animated zoomIn" style="padding-top: 14px;padding-bottom: 10px;">
            <div class="table-responsive"> 
                <div class="col-sm-12">                            
                    <table id="my_data_table42423" name="chart_of_account" class="table table-bordered table-striped table-hover table-responsive ">

                        <thead style="background-color: white;">
                            <tr>
                            <?php
                                 foreach($acc_list_cols as $row){?>
                              <th class="text-center"><?php echo $row->column_alias;?></th>
                              
                              <?php } ?>  
                                <th style="text-align: center;width:50px">Action </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (!empty($list)) {
                                foreach ($list as $list_item) {
                                    ?>
                                    <tr class="<?php if($list_item->active==0){?>inactive-item-dt<?php } ?>" style="<?php if($list_item->active==0){?>background-color: #ffcccb;<?php } ?>">

                                    <?php
                                 foreach($acc_list_cols as $row){ 

                                    // print_r($row->column_tbl_name);
                                     ?>
                              <td class="text-<?php echo $row->align;?>"><?php if($row->column_tbl_name == 'subName2'){

                                    $sb2 = $list_item->{$row->column_tbl_name};
                                    $space = '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
                                    $totspaces = '&nbsp;';

                                    $item = str_replace(':', '', substr($sb2, strrpos($sb2, ':')));
                                    $NumSpace = substr_count($sb2, ':');

                                    while ($NumSpace > 0) {
                                        $totspaces .= $space;
                                        $NumSpace--;
                                    }
                                    $name = $totspaces . $item;
                                    echo $name;
                              }else{echo $list_item->{$row->column_tbl_name};} ; ?>  </td>
                              
                              <?php } ?>

                                        
                                        <td class="text-blue text-center">                                        
                                            <a type="button" href="<?php echo base_url('Chatof_account_controll/selectUpdate') . '/' . $list_item->id; ?>"><i class="fa fa-hand-o-up "></i></a>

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
            $(document).ready(function () {

                $('#my_data_table42423').dataTable({
                "ordering": false
                });

                init_customize_colum('#my_data_table42423','Account');
                $("#my_data_table42423_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-3" type="checkbox" onclick="toggleDtShow()"><label for="box-3" style="color: #333;font-size: 13px">Show All</label></div></div>');

                $("input, textarea, select").click(
                        function () {
                            $(this).siblings('.validation_errors').remove('');
                            $(this).parent().siblings('.validation_errors').remove('');
                        }
                );
            });

            

            function toggleDtShow(){
                $(".inactive-item-dt").toggle();
            }

            function load_this_area(this_element) {
                var id_areaList = $(this_element).closest('tr').find(':nth-child(1)').html();
                var name = $(this_element).closest('tr').find(':nth-child(2)').html();
                var description = $(this_element).closest('tr').find(':nth-child(3)').html();
                var status = $(this_element).closest('tr').find(':nth-child(4)').html();

                $('#id_areaList').val(id_areaList);
                $('#name').val(name);
                $('#description').val(description);
            }

        </script>

        <div class="apnel-footer">
            <!--Footer-->
        </div><!-- /.box-footer-->
    </section><!-- /.content -->
</div> <!-- /.content-wrapper --> 

<script>
$(document).ready(function () {             
  $('.dataTables_filter input[type="search"]').css(
     {'width':'200px','display':'inline-block'}
  );
});
</script>