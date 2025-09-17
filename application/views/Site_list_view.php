<style>
.select-color {
   background-color: #ffcccb;
}
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper" style="min-height: 90vh;">

   <section class="content-header" style="padding-top: 0px;">
      <div class="col-sm-6" style="padding-left: 0px;">
         <h1 style="font-size: 24px;margin-top: 15px;margin-bottom: 0px;">
            <i class="fa fa-map-marker"></i> 
            Site List
         </h1>
      </div>
      <div class="col-sm-6" style="padding-right: 0px; margin-top:10px;margin-bottom:10px;padding-right: 30px;">
         <span class="pull-right">
         <a href="<?php echo base_url('Site_list_con/LoadSiteView'); ?>" class="btn btn-success btn-flat pull-right" style="border-radius: 4px;">Create Sites</a>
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
         <h5 class=" box-title col-sm-11">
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
         <div class="">
            <div class="box box-primary col-sm-12 animated zoomIn" style="padding-top: 14px;padding-bottom: 10px;">
               <div class="">
                  <div class="col-sm-12" id="table1">
                     <table id="my_data_table42423" name="site_list" class="table table-bordered table-striped table-hover table-responsive ">
                        <thead style="background-color: white;">
                           <tr>
                              <?php
                                 foreach($site_list_cols as $row){?>
                              <th class="text-center"><?php echo $row->column_alias;?></th>
                              <th hidden>active</th>
                              <?php } ?>
                              <th style="text-align: center;width:50px">Action </th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              if (!empty($list)) {
                                  foreach ($list as $list_item) {
                              $siteName	=	$list_item->realSiteName;
                              if($list_item->sub=="Y"){
                              $list_item->siteName="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$siteName;
                              }
                                      ?>
                           <?php if($list_item->active==1){ ?>
                           <tr class="<?php if($list_item->active==0){?>inactive-item-dt<?php } ?>" style="">
                              <?php
                                 foreach($site_list_cols as $row){?>
                              <td class="text-<?php echo $row->align;?>"><?php echo $list_item->{$row->column_tbl_name};?></td>
                              <td hidden><?php echo $list_item->active;?></td>
                              <?php } ?>
                              <td class="text-blue text-right" style="text-align: center">
                                 <a type="button" href="<?php echo base_url('Site_list_con/selectUpdate').'/'.$list_item->id; ?>" target="_blank"><i class="fa fa-hand-o-up "></i></a>
                                 <!--<button type="button" onclick="load_this_area(this);"><i class="fa fa-hand-o-up "></i></button>-->
                              </td>
                           </tr>
                           <?php }?>
                           <?php
                              }
                              }
                              ?>
                        </tbody>
                     </table>
                  </div>
                  <div class="col-sm-12" id="table2" style="display:none;">
                     <table id="my_data_table42423_2" name="site_list" class="table table-bordered table-striped table-hover table-responsive">
                        <thead style="background-color: white;">
                           <tr>
                              <?php
                                 foreach($site_list_cols as $row){?>
                              <th class="text-center"><?php echo $row->column_alias;?></th>
                              <th hidden>active</th>
                              <?php } ?>
                              <th style="text-align: center;width:50px">Action </th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                              if (!empty($list)) {
                                  foreach ($list as $list_item) {
                                      $siteName	=	$list_item->realSiteName;
                                      if($list_item->sub=="Y"){
                                          $list_item->siteName="&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$siteName;
                                      }
                                      ?>
                           <tr class="" style="<?php if($list_item->active==0){ ?>background-color: #ffcccb<?php } ?>">
                              <?php
                                 foreach($site_list_cols as $row){?>
                              <td class="text-<?php echo $row->align;?>"><?php echo $list_item->{$row->column_tbl_name};?></td>
                              <td hidden><?php echo $list_item->active;?></td>
                              <?php } ?>
                              <td class="text-blue text-right" style="text-align: center">
                                 <a type="button" href="<?php echo base_url('Site_list_con/selectUpdate').'/'.$list_item->id; ?>" target="_blank"><i class="fa fa-hand-o-up "></i></a>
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
               var tbl;
               var tbl2;
                   $(document).ready(function () {
               
                       tbl=$('#my_data_table42423').DataTable({
                           "bInfo": true,
                           "bFilter": true,
                           paging: true,
                           orderable: true,
                           "order": [[ 1, "asc" ]],
                           "oLanguage": {
                               "sLengthMenu": "Show _MENU_ Sites"
                           },
                       });
               
                       tbl2=$('#my_data_table42423_2').DataTable({
                           "bInfo": true,
                           "bFilter": true,
                           paging: true,
                           orderable: true,
                           "order": [[ 1, "asc" ]],
                           "oLanguage": {
                               "sLengthMenu": "Show _MENU_ Sites"
                           },
                           // rowCallback: function( row, data, index ) {
                           //     console.log(row);
                           //     if (data[1] == 0) {
                           //         $(row).hide();
                           //     }
                           // }
               
                       });
               
                       // tbl.rows().every( function ( rowIdx, tableLoop, rowLoop ) {
                       //     var data = this.data();
                       //     console.log(rowLoop);
                       //     if (data[1] == 0) {
                       //         $(data).hide();
                       //         console.log("this is inactive" + data[0]);
                       //         // $(rowIdx).remove();
                       //     }else{
                       //         console.log("this is active" + data[0]);
                       //     }
                          
                       // } );
               
                       init_customize_colum('#my_data_table42423','Site');
                       init_customize_colum('#my_data_table42423_2','Site');
               
                       $("#my_data_table42423_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-3" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #333;font-size: 13px">Show All</label></div></div>');
                       $("#my_data_table42423_2_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-32" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #333;font-size: 13px">Show All</label></div></div>');
                       
                       $("input, textarea, select").click(
                           function (){
               //                                alert("hi");
               //                               alert ($(this).siblings('.validation_errors').html());
                              $(this).siblings('.validation_errors').remove('');
                              $(this).parent().siblings('.validation_errors').remove('');
                           }
                       );                        
                   });
               
               
                   function toggleDtShow(obj){
                       var chk=false;
                       if(obj.checked){
                           chk=true;
                       }else{
                           chk=false;
                       }
               
                       tbl.destroy();
                       tbl2.destroy();
               
                       $(".inactive-item-dt").toggle();
               
                       tbl=$('#my_data_table42423').DataTable({
                           "bInfo": true,
                           "bFilter": true,
                           paging: true,
                           orderable: true,
                           "order": [[ 1, "asc" ]],
                           "oLanguage": {
                               "sLengthMenu": "Show _MENU_ Sites"
                           }
               
                       });
               
                       tbl2=$('#my_data_table42423_2').DataTable({
                           "bInfo": true,
                           "bFilter": true,
                           paging: true,
                           orderable: true,
                           "order": [[ 1, "asc" ]],
                           "oLanguage": {
                               "sLengthMenu": "Show _MENU_ Sites"
                           }
               
                       });
               
                       init_customize_colum('#my_data_table42423','Site');
                       init_customize_colum('#my_data_table42423_2','Site');
               
                       $("#my_data_table42423_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-3" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #666;">Show All</label></div></div>');
                       $("#my_data_table42423_2_length").append(' <span class="checkb"><div class="form-group" style="margin: 10px;color: #666;padding-left: 20px;"><input id="box-32" class="box-3" type="checkbox" onclick="toggleDtShow(this)"><label for="box-3" style="color: #666;">Show All</label></div></div>');
                       $(".box-3").prop("checked",chk);
               
                       if (chk == true) {
                           // tbl
                           // .page.len(-1) // set the length to -1
                           // .draw()
                           $('#table2').show();
                           $('#table1').hide();
                           } else {
                           // tbl
                           // .page.len(10) // set the length to -1
                           // .draw()
                           $('#table2').hide();
                           $('#table1').show();
                       }
                   }
                   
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
         </div>
         <!-- /.box-body -->
         <div class="apnel-footer">
            <!--Footer-->
         </div>
         <!-- /.box-footer-->
      </div>
      <!-- /.box -->
   </section>
   <!-- /.content -->
</div>
<!-- /.content-wrapper -->


<script>
   $(document).ready(function () {             
     $('.dataTables_filter input[type="search"]').css(
        {'width':'200px','display':'inline-block'}
     );
   });
</script>

