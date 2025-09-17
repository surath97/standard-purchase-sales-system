<style>
  @media (min-width: 992px) {

.col-md-2,
.col-sm-2,
.col-lg-2 {
    width: 14.2%;
    
    margin-top: 10px;
    *width: 17.5%;
}
}

.col-md-3 {
width: 17.5%;
padding: 0px 3px 0px 0px;
*width: 17.5%;
margin-left: -60px;
margin-top: 10px;
}

.col-md-4 {
width: 17.5%;
padding: 0px 3px 0px 0px;
*width: 17.5%;
margin-right: 20px !important;
}

.table {
width: 97.8%;
margin-left: 12px;
margin-top: 10px;
}

.col-md-12 {
width: 98.9%;
margin-left: 10px;
margin-bottom: 10px;
}

.col-md-2 {
width: 14%;
padding: 0px 3px 0px 0px;
*width: 14%;
margin-left: 20px;
}

.col-md-1 {
width: 8%;
padding: 0px 3px 0px 0px;
*width: 8%;
margin-left: 30px;
margin-top: 10px;
}
.box {
    position: relative;
    border-radius: 3px;
    background: #ffffff;
    border-top: 3px solid #d2d6de;
    margin-bottom: 20px;
    width: 98% !important;
    box-shadow: 0 1px 1px rgba(0, 0, 0, 0.1);
    margin-left: 1% !important;
}
.col-sm-12 {
    width: 104%;
    margin-left: -22px;
}
.td{
  overflow-x:scroll;
  width:98.6%;
}
.td1{
  overflow-x:scroll;
  width:98.%;
}
.select2-container--default .select2-selection--single .select2-selection__arrow b {
        margin-top: 4px;
    }

    .select2-container--default .select2-selection--single {
        border: 1px solid rgba(0, 0, 0, 0.2);
        height: 34px;
        border-radius: 4px;
        padding-top: 6px;
        padding-left: 1px;
        width: 100%;

    }

    span.select2.select2-container.select2-container--default {
        width: 100% !important;
    }

    .hide {
        visibility: hidden;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 21px;
        /* margin-right: -10px; */
    }

    .form-group-sm .form-control,
    .form-group .form-control,
    .form-control {
        padding: 6px !important;
        border-radius: 4px !important;
        height: 34px;
    }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    
    <!-- Content Header (Page header) -->
    <!-- <section class="content-header">
        <h1>
            <i class="fa fa-bars"></i>
            User Wise Transactions
            <small>it all starts here</small>
        </h1>
    </section> -->
    <section class="content-header" style="padding-top:10px;">
        <div class="col-md-6" style="padding:5px 0px 5px 0px;">
            <h1 class="heading-h1">
                <i class="fa  fa-list -alt fa-fw"></i>
                User Wise Transactions
            </h1>
        </div>

        <div class="col-md-6 pull-right no-padding" style="text-align: right">
            <?php echo form_open(); ?>
            <button type="submit" id='submit' value="view_report" name="view_report" class="btn btn-info pull-right btn-flat pull" style='border-radius:4px;'><i class="fa fa-list "></i> View Report</button>
        </div>
    </section>

    <!-- Main content -->
    <section>

        <!-- Default box -->
        <!-- <div class="box"> -->
            <!-- <div class="box-header with-border">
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
                <i class="fa  fa-map-marker fa-fw"></i> Area List
                    <br>
                </h5>
                <div class="box-tools pull-right">
                    <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
                </div>
            </div> -->
			    <!-- <div class="panel panel-primary">
                        <div class="panel-heading"><h4->Filter Panel</h4-></div>
                        <div class="panel-body">
                           <?php echo form_open(); ?>
                            <div class="box-body">
                                    <div class="col-sm-6">
                                   
                                        <div class="form-group">
                                            <label for="dates" class="col-sm-3 control-label ">Username:
                                                <span style="color:red;" >*</span>
                                            </label>
                                            <div class="col-sm-9">
                                                <select name="user" id="user" class="form-control required" >
													<option >All</option>
													<?php 
													foreach($users as $row){?>
													
                                                                                                        <option <?php if($username==$row->username){?> selected="" <?php }?> value="<?php echo htmlentities($row->username);?>"><?php echo htmlentities($row->username);?></option>
													
													<?php } ?>
												
												</select>
                                                                                            </div>
                                        </div>
                                    </div>
                                   
                                   
                                </div>                                
                            
                                
                                
                                <div class="box-footer">
                                    <div class="col-sm-4 btn-toolbar "></div>
                                    <div class="col-sm-8 btn-toolbar col-sm-offset-6">
                                        <button type="submit" value="view_report" name="view_report" class="btn btn-info pull-right btn-flat"><i class="fa fa-list "></i> View Report</button>
                                    </div>
                                </div> 
                            <?php form_close(); ?>
                        <hr>
                        </div>                        
                    </div> -->
            <!-- <div class="box-body well"> -->

                <div class="box box-primary col-sm-12 animated zoomIn">
                    <!-- <div class="box-header with-border">

                    </div> -->
                    <form class="form-horizontal" action="<?php echo base_url('Report_noncon_1/submit_PI_detail'); ?>" method="post">
                <div class='row'>
                    <div class="col-md-2 col-sm-6 price ">
                        <label for="dates" class="col-sm-12" style='margin-left: -10px;'>Dates</label>
                        <select name="dates" id="erp_date_range_category_select" class=" required">
                            <?php foreach ($this->date_range_types as $value) : ?>
                                <option value="<?php echo $value ?>" <?php $dates = empty($dates) ? 'This Month' : $dates;
                                                                        echo ($dates == $value ? 'selected' : '') ?>><?php echo $value ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php echo form_error('dates'); ?>
                    </div>
                    <div class="col-md-1 col-sm-6  ">
                        <label for="from" class="col-sm-12" style='margin-left: -40px;'>From</label>
                        <input type="text" class="form-control date-picker erpDatePickerFrom  required" style='margin-left: -30px;' data-date-format="yyyy-mm-dd" name="from" id="from" placeholder="">
                    </div>
                    <div class="col-md-1 col-sm-6  ">
                        <label for="to" class="col-sm-12" style='margin-left: -71px;'>To</label>
                        <input type="text" class="form-control date-picker erpDatePickerTo required" style='margin-left: -60px;' data-date-format="yyyy-mm-dd" name="to" id="to" placeholder="">
                    </div>
                    <div class="col-md-3 col-sm-6  ">
                        <label for="to" class="col-sm-12" style='margin-left: -13px;'>Username</label>
                        <select name="user" id="user" class="form-control required" style='margin-left: -60px;'>
                            <option>All</option>
                            <?php
                                foreach ($users as $row) { ?>

                                    <option <?php if ($username == $row->username) { ?> selected="" <?php } ?> value="<?php echo htmlentities($row->username); ?>"><?php echo htmlentities($row->username); ?></option>

                                <?php } ?>

                        </select>
                    </div>
                    <div class='col-md-2 col-sm-6 price '></div>
                    <div class="col-md-4 col-sm-6 price pull-right ">
                        <label for="to" class="col-sm-12" style='margin-left: -14px;margin-top:10px;'> Search</label>
                        <input type="text" data-table="table_report" data-table-cols="2" class="form-control search-table required" value="" style='margin-right:-30px;' name="searchText" id="searchText" placeholder="">
                    </div>
                </div>
            </form>
           
                    <!-- <div class="panel panel-body well"> -->
              
                        <!--<div style="background-size:5" style="background-color: white" class="panel panel-body well"></div>-->                                             
                        <div class="col-sm-12"> 
                        <div id='td' class='' style="">
                            <table id="datatbl2" name="site_list" class="table table-bordered table-striped table-hover table-responsive ">
                                                 

                                <thead style="background-color: white;">
                                  
                                    <tr>    
                                        
									   
									   <th>Type</th>
                                       <?php
                                          $i=0;
                                           foreach($users as $rowuser){
                                            $i++;?>
                                            <th class='text-center' style='width:100%'><?php echo htmlentities($rowuser->username);?></th>
                                           <?php }?>
                                       <th>Number Of Records</th>
									 
                                         
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
									if(isset($data[0])){
									$i=0;
									$z=0;
									$previous="";
									$previousType="";
									$previous2="";
									$lastId=0;
									$i=0;
                                    foreach($data as $row){
										
										
										
										$i++;
									if($i==1 ){
										?>
										<!-- <td><b><?php echo htmlentities($username);?></b></td>
                                      <td></td>
									   <td></td> -->
									   
									<?php } if(count($data)!=($i)){ ?>
										<tr>    
                                        
									  
									    
                                      <td><?php echo htmlentities($row->Type);?></td>
                                      <?php
                                           foreach($users as $rowuser){
                                            ;?>
                                            <td class='text-center' style='width:100%'></td>
                                           <?php }?>
									   <td><?php echo htmlentities($row->num_of_records);?></td>
                                   
                                         
                                    </tr>
										
										
									<?php  }
									if(count($data)<($i+1)){?>
											<tr>    
                                        
								<td></td>
                                      <td></td>
									   <td></td>
									   
									   </tr>    
									   <tr>    
									    
                                      <td><b><?php echo htmlentities($row->Type);?></b></td>
                                      <?php
                                           foreach($users as $rowuser){
                                            ;?>
                                            <td class='text-center' style='width:100%'></td>
                                           <?php }?>
									   <td><b><?php echo htmlentities($row->num_of_records);?></b></td>
                                   
                                         
                                    </tr>
										
										<?php
									}
									
									} }
                                    ?>
                                        
                                                     
                                </tbody>
                            </table>
                        </div>
                        </div>
                        
                    <!-- </div> -->
                        
                    
                <script>
                     $(document).ready(function(){
                        $( window).load(function(){
                     //convert php array to jquery array
                    var users =  <?php echo json_encode($users); ?>; 
                    var data =  <?php echo json_encode($data); ?>; 
                    console.log(data)
                    var sum =0;
                    var value = $( "#user option:selected" ).text();
                    // for(var j=0;j<data.length;j++){
                    //   if(value == data[j].username){
                    //     sum = data[j].num_of_records; 
                    //    }
                    //   }
                    //   console.log(sum)
                 for(var i=0;i<users.length;i++){
                     console.log(users[i].username)
                      for(var j=0;j<data.length;j++){
                        sum = data[j].num_of_records;
                        type =data[j].Type 
                        console.log('data'+data[j].num_of_records)
                        
                      }
                      
                          if(value == 'All'){
                                //     $(this).find('th').after('<th>'+users[i].username+'</th>');
                                //   //  $(this).find('td').eq(0).after('<td>'+sum+'</td>'); 
                            $( "#td" ).addClass( "td" );
                          }else if((value == users[i].username)){
                                    $('table').find('tr').each(function(){
                                      
                                        $(this).find('th').eq(0).after('<th>'+value+'</th>');
                                     
                                    
                                      $( "#td" ).removeClass( "td" );
                                      $( "#td" ).addClass( "td1" );   
                                    });
                          }else{
                                    $("tr").each(function() {                                   
                                        $(this).children("th:eq("+(i)+")").nextAll().hide();      
                                        $(this).children("td:eq("+(i)+")").nextAll().hide();
                                        $(this).children("td:last-child").show();
                                        $(this).children("th:last-child").show();
                                    });       
                                                       
                          }
                        
                    }
                        
                   
                 
            });
// 						 $('#datatbl2').dataTable({
// //        paging: true,
//         "bFilter": true,
//         "ordering": false,
//         paging: false,
//         orderable: false,
//     });
	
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
        <!-- </div> -->

    </section><!-- /.content -->
</div> <!-- /.content-wrapper -->