<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
   <form class="form-horizontal " action="<?php echo base_url('Un_approvals_controll/submitForm'); ?>" method="post" onsubmit=' before_submit();'>

      <section class="content-header" style="padding-top: 0px;">
         <div class="col-sm-6" style="padding-left: 0px;">
            <h1 style="font-size: 24px;margin-top: 15px;">
               <i class="fa fa-bars"></i>
               Budget Request Un Approval
            </h1>
         </div>
         <div class="col-sm-6" style="padding-right: 0px; margin-top:10px;margin-bottom:10px;padding-right: 30px;">
            <span class="pull-right">
                <button type="submit" value="budget_request" name="budget_request" class="btn btn-success pull-right "><i class="fa fa-arrow-circle-up"></i> UnApproved & Close</button>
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



         <div class="box box-primary col-sm-12 animated zoomIn" style="padding-top: 14px;padding-bottom: 10px;">
            <div class="col-sm-12 table-responsive">
               <table id="my_data_table22" name="my_data_table2" class="table table-bordered table-striped table-hover  ">
                  <thead style="background-color: white;">
                     <tr>
                        <th style="text-align: center;width:50px">Number</th>
                        <th style="text-align: center;width:100px">Date</th>
                        <th style="text-align: center">Payee Name</th>
                        <th style="text-align: center;width:100px">Amount</th>
                        <th style="text-align: center;width:80px">User</th>
                        <th style="text-align: center;width:100px">Un Approval &nbsp;&nbsp; <input id="allcheckok" name="allcheckok" onclick="AllCheck();" type="checkbox" ></th>
                        <th hidden="" style="text-align: center">Serial_NO </th>
                        <th style="text-align: center;width:50px">View</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php
                        if (!empty($BudgetRequest)) {
                            $rowID = 0;

                            foreach ($BudgetRequest as $list) {
                              ?>
                     <tr>
                        <td> <?php echo $list->serialNo; ?></td>
                        <td style="text-align: center"> <?php echo $list->date; ?></td>
                        <td> <?php echo $list->venName; ?></td>
                        <td style="text-align: right"> <?php echo number_format($list->amount, '2', '.', ','); ?></td>
                        <td> <?php echo htmlentities($list->save_username); ?></td>
                        <td style="text-align: center"><input id="checkbox<?php echo $rowID ?>" name="checkbox<?php echo $rowID ?>" type="checkbox" >&nbsp;&nbsp;</td>
                        <td hidden="">
                            <input type="hidden" name="serial<?php echo $rowID ?>" value="<?php echo $list->serialNo; ?>" id="serial<?php echo $rowID ?>">
                            <input type="hidden" name="ID<?php echo $rowID ?>" value="<?php echo $list->id; ?>" id="ID<?php echo $rowID ?>">
                        </td>
                        <td style="text-align: center"><a type="button" target="_blank" href="<?php echo base_url('Budget_request/SelectUpdate/'.$list->ID);?>" ><i class="fa fa-hand-o-up "></i></a></td>
                     </tr>
                     <?php $rowID++;
                     }
                      }?>
                  </tbody>
               </table>
               <button type="submit" value="budget_request" name="budget_request" class="btn btn-success pull-right hide"><i class="fa fa-arrow-circle-up"></i> Approved & Close</button>
            </div>
            <input type="hidden" id="table_size" name="table_size" value="<?php echo count($BudgetRequest);?>">
   </form>
   </div>
   <script>
      var tbl;
      $(document).ready(function () {
          var tableSize = $('#my_data_table tbody tr').length;
          //document.getElementById('table_size').value = tableSize;
      //                           alert(tableSize);

          tbl = $("#my_data_table22").DataTable(
              {
                  "ordering": false
              }
          );

      });

      function before_submit() {
          $("#my_data_table22_filter .input-sm").val("");
          tbl.destroy();


      }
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
          var tableSize = $('#my_data_table_2 tbody tr').length;
          var tableSize = $('#table_size').val();

          if(document.getElementById("allcheckok").checked==true){
              for(i=0;i<tableSize;i++){
                  if(document.getElementById("checkbox"+i)){
                      document.getElementById("checkbox"+i).checked=true;
                  }
              }

          }else{
              for(i=0;i<tableSize;i++){
                  if(document.getElementById("checkbox"+i)){
                      document.getElementById("checkbox"+i).checked=false;
                  }
              }


          }

      }
   </script>
   <div class="apnel-footer">
   <!--Footer-->
   </div><!-- /.box-footer-->
   </section><!-- /.content -->
</div>
<!-- /.content-wrapper -->
<script>
   $(document).ready(function () {
     $('.dataTables_filter input[type="search"]').css(
        {'width':'200px','display':'inline-block'}
     );
   });
</script>


<?php
    $error_msg_modal = $this->session->flashdata('error_msg_modal');
    if (!empty($error_msg_modal)) {
        ?>

        <div id="notificationModal_2" class="modal fade" role="dialog" style="">
            <div class="modal-dialog" style="border:8px solid #222d32;width:800px;" style="">
                <!-- Modal content-->
                <div class="modal-content">
                    <div class="modal-header " style="background:#222d32;color:white;">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title">Notification</h4>
                    </div>
                    <div class="modal-body" id="" style="text-align: center;">
                        <p><?php echo $this->session->flashdata('error_msg_modal'); ?></p>
                    </div>
                    <div class="modal-footer">
                        <center>
                        <button data-dismiss="modal" type="button" class="btn btn-success">OK</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).ready(function () {
                $('#notificationModal_2').modal('show');
            });

        </script>

        <?php
        $this->session->set_flashdata("error_msg_modal", "");
    }
?>