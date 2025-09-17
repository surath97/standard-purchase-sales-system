<style>
.content-header {
    position: relative;
    padding: 15px 0px 0 0px !important;
}
</style>
<div class="content-wrapper">
<section class="content-header header-no-top-padding">

    <div class="col-sm-12 no-padding header-new-parent" style="">
        <div class="col-sm-4 header-new-child">
            <h1 style="font-size: 24px;margin-top: 0px;margin-bottom: 15px;">
                <i class="fa fa-bars fa-fw"></i> Item Category
            </h1>
        </div>
        <div class="col-sm-8 header-new-child" style="padding-right: 45px;">
            <span class="pull-right">
                <a href="<?php echo base_url('Item_cat_con/LoadListView'); ?>" class="btn btn-success  btn-flat pull-right" style="border-radius: 4px" >Create Category Book</a>
                
            </span>
        </div>
    </div>

    <section class="content">
        <div class="">
                
                    <?php 
                    $success_msg = $this->session->flashdata('success_msg');
                    if (!empty($success_msg)) { ?>
                    <h5 class=" box-title col-sm-11">
                        <div class="alert alert-info information col-sm-10" style="border: 2px solid #0099CC; padding: 10px 40px; border-radius: 10px; font-size:16px">
                            <i class="fa fa-thumbs-o-up fa-fw"></i>
                            <?php echo $this->session->flashdata('success_msg'); ?>
                        </div>
                    </h5>
                        <?php $this->session->set_flashdata("success_msg", "");
                    } ?>
                   
                    <?php 
                    $error_msg = $this->session->flashdata('error_msg');
                    if (!empty($error_msg)) { ?>
                    <h5 class=" box-title col-sm-11">
                        <div class="alert alert-warning information col-sm-10" style="border: 2px solid #CC0033;padding: 10px 40px; border-radius: 10px;font-size:16px">
                            <i class="fa fa-thumbs-o-down fa-fw"></i>
                        <?php echo $this->session->flashdata('error_msg'); ?>
                        </div>
                    </h5>
                        <?php $this->session->set_flashdata("error_msg", "");
                    } ?>
                   
            <div class="">
                    <br>
                    <div class="box box-primary col-sm-12 animated zoomIn">
                        <br>
                                                           
                        <div class="col-sm-12">                            
                            <table id="clsListTbl" name="site_list" class="table table-bordered table-striped table-hover table-responsive ">
                               
                                <thead style="background-color:white">
                                    <tr>
                                        <th>Category Name</th>
                                       <th style="text-align: center;width:50px">Action </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!empty($list)) {
                                        foreach ($list as $list_item) {
                                            ?>
                                            <tr>
                                                <td> <?php echo $list_item->catName; ?></td>

                                                <td class="text-blue text-right" style="text-align: center">                                        
                                                    <a type="button" href="<?php echo base_url('Item_cat_con/selectUpdate').'/'.$list_item->id; ?>"><i class="fa fa-hand-o-up "></i></a>
                                                  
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
            </div><!-- /.box-body -->
            <div class="apnel-footer">
                <!--Footer-->
            </div><!-- /.box-footer-->
        </div><!-- /.box -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->
<script>
$(document).ready(function(){
   $('#clsListTbl').dataTable({
        "oLanguage": {
            "sLengthMenu": "Show _MENU_ Items",
        }
    });         
}); 

$(document).ready(function () {             
  $('.dataTables_filter input[type="search"]').css(
     {'width':'200px','display':'inline-block'}
  );
});
</script> 