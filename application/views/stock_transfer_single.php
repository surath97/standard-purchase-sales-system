<style>
    .popover-title {
        background: #05056b; 
        font-size: 18px;
        text-align: center;
        color: white;
    }
    .alertBtn{
        padding:5px 25px 5px 25px;
    }
    #aa{
        background-color: pink;
        width: 100px;
        margin-left: 0px;
        color: black;
        text-align: left;
        font-weight: bold;
        padding: 4px;
        /*text-transform: uppercase;*/
        font-family: Verdana, Arial, Helvetica, sans-serif;
        font-size: xx-small;
    }
    #space{
        width:3px;
    }
	.hidden{
		display:none;
	}
	.show{
		visibility: visible;
	}
    .right-align{
        text-align: right;
    }
    .content-header{
        padding : 0 15px;
    }

    .content-header .heading , .content-header .master-list-buttons{
        margin : 0px;
        padding: 0px;
    }
    .content-header .heading h1{
        font-size : 24px;
        margin : 0;
        padding-top: 15px;
    }
    .content-header .master-form-buttons{
        padding-right : 0px;
    }

    .content-header .master-form-buttons label{
        height : auto;
        margin : 10px 3px 10px 0;
    }
    .content-header .master-form-buttons label.last{
        height : auto;
        margin : 10px 0px 10px 0;
    }

    .content .box{
        padding : 20px 20px;
        margin : 0;
    }
    .card-left{padding-right:10px;}
    .card-right{padding-left:10px;}
    .content table thead{
        background-color: white;
    }
    .panel .panel-heading{
        font-weight: bold;
    }
    .form-group-sm{
        margin-bottom : 5px;
    }
    .form-group{
        margin-bottom : 15px;
    }
    textarea.form-control , textarea.form-control-sm{

        border: 1px solid #a1a1a1;
        outline: 0;

		font-size: 14px !important;
        padding : 5px 8px;
        border-radius : 4px !important;
	}
    .form-group-sm .form-control, .form-group .form-control, .form-control , .form-control-sm {

        border: 1px solid #a1a1a1;
        outline: 0;

        font-size: 14px !important;
        padding : 5px 8px;
        border-radius : 4px !important;
    }
    .form-group.last{
        margin-bottom : 6px;
    }
    label {
        display: inline-block;
        max-width: 100%;
        margin: 0;
        font-weight: 700;
    }
    .select2-container--default .select2-selection--single, .select2-selection .select2-selection--single{

        border: 1px solid #a1a1a1;
        outline: 0;

        padding:5px 8px;
        border: 1px solid #d2d6de;
        border-radius : 4px;
        height:30px;
    }
    .select2-selection__arrow{
        height:30px !important; 
    }
    .select2-container .select2-selection--single .select2-selection__rendered{
        padding-left : 0;
    }
	.select2-container--default .select2-selection--single .select2-selection__rendered{
		line-height: 28px;
        
	}
    .select2-container{
        width : 100%!important;
    }
    .has-feedback label ~ .form-control-feedback {
        top: 20px;
    }
    .p-0{padding:0 !important;}
    .m-0{margin:0 !important;}
    .w-100{width:100% !important;}
	.margin-right{
		margin-right:5px !important;
	}
    /* label{margin-top : 5px;} */

    .btn{
        border-radius : 4px;
    }
    .btn-grid-delete {
        padding: 2.5px 7px;
    }
    .master-form-buttons::after {
        content: "";
        display: block;
        clear: both;
    }
    table{
        margin-bottom : 10px;
    }
    table td {
        padding: 0.5px !important;
    }
    td{
        text-align : left;
    }
    th{
        text-align : center;
    }
    .select2-container--default .select2-selection--single {
        border: 1px solid #a1a1a1;
        border-radius: 4px !important;
        outline: 0;
    }
    .well{
        padding :10px 10px !important;
    }
    .box-footer{
        display : flex;
    }
    .col-sm-1,.col-sm-2,.col-sm-3,.col-sm-4,.col-sm-5,.col-sm-6,
    .col-sm-7,.col-sm-8,.col-sm-9,.col-sm-10,.col-sm-11{
        padding : 0 3px 0 0;
    }
</style>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="col-sm-4 heading" style="padding-bottom:15px;">
            <h1>
                <i class="fa fa-bars"></i>
                Inventory Transfer
                <!--<small>it all starts here</small>-->
            </h1>
        </div>
        <div class="col-sm-8 master-form-buttons">
            <a href="#" class="pull-right" style="margin: 15px 0;"><i id="dateConIcon" class="fa fa-circle text-danger"></i> <span id="dateConWord">Date Control is Inactive.</span></a>
            <label class="pull-right" style="margin-top:15px;"> 

                <strong style="margin-right:10px;">
                    <span style="color:black;"> 
                        <i class="fa fa-user"></i> Saved User: &nbsp;
                    </span> 
                    <?php echo $stockheader['username'];?>

                    <span style="color:black;padding-left:20px;"> 
                        <i class="fa fa-calendar"></i> Datetime: &nbsp;
                    </span> 
                    <?php echo $stockheader['datetime']; ?>
                    
                </strong>

            </label>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">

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
        <div class="box-tools pull-right hide">
            <button class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"><i class="fa fa-minus"></i></button>
        </div>
        <form id="transfer" class="form-horizontal " action="<?php echo base_url('Stock_transfer_con/submitForm'); ?>" method="post"  >
            <div class="box col-sm-12 p-0" style="padding : 15px 25px 10px 25px !important;border:none;margin-bottom:5px;">
                <?PHP
                if($this->dateControlForm[24]->form == 'Inventory Transfer'){

                    $backDate = $this->dateControlForm[24]->backDate;
                    $forwardDate = $this->dateControlForm[24]->forwardDate;
                    $isCheckckb = $this->dateControlForm[24]->isCheckckb;
                }else{

                    $backDate =0;
                    $forwardDate =0;
                    $isCheckckb =0;
                }
                ?>
            
                <div class="row" style="padding: 0 15px 0 15px;">
                    <div class="col-sm-3" >             
                        <div class="form-group-sm">
                            <label for="output_qty" class=" ">From Site &nbsp;  </label>
                            <input type="text" class="form-control "  value="<?php echo $stockheader['from']; ?>" name="from_site" id="from_site" readonly >
                        </div>      
                    </div>
                    <div class="col-sm-3" >          
                        <div class="form-group-sm">
                            <label for="input_amnt" class=" ">To Site &nbsp;  </label>
                            <input type="text" class="form-control "  value="<?php echo $stockheader['to']; ?>" name="to_site" id="to_site" readonly >
                        </div>        
                    </div>
                    <div class="col-sm-3" >                                            
                        <div class="form-group-sm">
                            <label for="class" class=" ">Class &nbsp;  </label>
                            <input type="text" class="form-control "  value="<?php echo $stockheader['class']; ?>" name="class" id="class" readonly >
                        </div>         
                    </div>
                    <div class="col-sm-3" >
                        <div class="form-group-sm">
                            <label for="voucher_no" class=" ">Inventory Transfer No &nbsp;  </label>
                            <input type="text" class="form-control "  value="<?php echo $stockheader['refNumber']; ?>" name="ref_no" id="ref_no" readonly >
                        </div>            
                    </div>
                </div>
                <div class="row" style="padding: 0 15px 0 15px;">
                    
                    <div class="col-sm-6" >           
                        <div class="form-group-sm">
                            <label for="output_amnt" class=" ">Memo &nbsp;  </label>
                            <textarea class="col-sm-12"  value="<?php echo $stockheader['memo']; ?>" name="memo" id="memo" style="resize: none;"></textarea>
                            <!-- <input type="text" class="form-control "  value="<?php echo $stockheader['memo']; ?>" name="memo" id="memo" > -->
                        </div>                  
                    </div>
                    <div class="col-sm-3 pull-right" >
                        <div class="form-group-sm">
                            <label for="transfer_date" class=" ">Transfer Date &nbsp;  </label>
                            <input type="text" class="form-control "  value="<?php echo $stockheader['outDate']; ?>" name="transfer_date" id="transfer_date" readonly onchange="validateDate();">
                        </div>         
                    </div>  
                    <div class="form-group-sm  col-sm-3 hide">
                        <label for="" class=" ">Create User </label>
                        <input type="text" class="form-control" value="<?php echo $stockheader['username'];?>" readonly>
                    </div>
                                
                </div>
            </div>

            <script>
                function  changerGridClass(){
                    var row= document.getElementById('rowCount').value;
                    //alert(row);
                    var clz= document.getElementById('class').value;
                    for(var i=0;i<row;i++){
                        if( document.getElementById('class'+i).value==''){
                            document.getElementById('class'+i).value=clz;
                        }

                    }
                    refreshAllSelect();
                }

            </script>
            <div class=" box-body col-sm-12 p-0" style="margin-bottom:5px;">
                <div class=" panel panel-body well m-0">
                    <div class="col-sm-12" style=" max-width: 450; padding:0 0 6px !important">
                        <table id="tabl" name="site_list" class="table table-bordered table-striped table-hover table-responsive margin-bottom-0" style="table-layout: fixed">
                            
                            <thead style="background-color: white;" class="form-group-sm">
                                <tr>
                                    <!--<th>Ref No</th>-->
                                    <th style="width:18% !important">Item Name</th>
                                    <th style="width:18% !important">Description</th>
                                    <th style="width:9% !important; text-align: center">OnHand</th>
                                    <th style="width:10% !important; text-align: center">Unit</th>
                                    <th style="width:6% !important; text-align: center">Qty</th>
                                    <th hidden style="width:10% !important; text-align: center">Class</th>
                                    <th style="display: none">ID</th>
                                    <th style="width:3% !important"></th>
                                    <th hidden></th>
                                    <?php
                                    if($this->serialTracking){?>
                                        <th style="width:3% !important">SN</th>
                                    <?php } ?>
                                        
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if (!empty($listItemInput)) {
                                    $i=0;
                                    foreach ($listItemInput as $list_item) {
                                        $serialList =   $list_item->{"20_other3"};
                                        ?>
                                        <tr>
                                            <td id="particular_td<?php echo $i; ?>">

                                                <select onchange="getItemCost(this.value, '<?php echo $i; ?>', 'trns');" class="selectize" name="item_trns<?php echo $i; ?>" id="item_trns<?php echo $i; ?>" style="width:100%;height:30px;"  >
                                                    <option ></option>
                                                    <option value=''>Advance Search</option>
                                                    <option value="<?php echo $list_item->item; ?>" selected><?php echo $list_item->item; ?></option>
                                                        <?php
                                                        for ($z = 0; $z < (count($itemCodes)-1); $z++) {?>
                                                        <option value="<?php echo $itemCodes[$z]['value'];?>"
                                                                <?php if($itemCodes[$z]['value']==$list_item->item) {
                                                                    echo "selected";
                                                                    }else if(!empty($serialList)){echo "disabled";}?>><?php echo $itemCodes[$z]['text'];?></option>
                                                        <?PHP  } ?>
                                                </select>
                                            </td>
                                            
                                            <td> 
                                                <input name="description_trns<?php echo $i; ?>" id="description_trns<?php echo $i; ?>" style="font-size: 9;width:100%;height:30px;" type="text" value="<?php echo htmlentities($list_item->description); ?>" />
                                            </td>
                                                
                                            <td id="onHand_td<?php echo $i; ?>" >
                                                <?php if ($i == 0) { ?>
                                                    <input id="onHand_trns<?php echo $i; ?>" name="onHand_trns<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="text-align: center;width:100%;height:30px;" type="text" value="<?php echo htmlentities($list_item->on_hand_max); ?>"  disabled="" /> 
                                                <?php } else { ?>
                                                    <input id="onHand_trns<?php echo $i; ?>" name="onHand_trns<?php echo $i; ?>" class="form-control-sm" rows="1" placeholder="" style="text-align: center;width:100%;height:30px;" type="text" value="<?php echo htmlentities($list_item->on_hand_max); ?>" disabled=""/> 

                                                <?php } ?>
                                            </td>
                                            
                                            
                                            <td> 
                                                <input id="unit_trns<?php echo $i; ?>" name="unit_trns<?php echo $i; ?>" class="form-control-sm" style="width:100%;height:30px;" type="text" value="<?php echo htmlentities($list_item->um); ?>" />
                                            </td>
                                            <td> <input id="qty_trns<?php echo $i; ?>" name="qty_trns<?php echo $i; ?>"  <?php if(!empty($serialList)){echo "readonly";}?> class="form-control-sm" rows="1" placeholder="" style="text-align: center;width:100%;height:30px;" type="number" min='1' value="<?php echo htmlentities((int)$list_item->transferqty); ?>"  max="<?php echo htmlentities($list_item->on_hand_max + (int)$list_item->transferqty); ?>"/></td>
                                            <td hidden>
                                                <select name="class<?php echo $i; ?>" id="class<?php echo $i; ?>" style="width: 100%;height:30px; " >
                                                    <option ></option>
                                                    <?php
                                                    foreach ($classlist as $row){
                                                        echo '<option value="' . $row->className . '"' ;
                                                        
                                                        if($row->className ==$list_item->classs){
                                                            echo "selected>" .$row->className ."</option>";
                                                        }else{
                                                            echo '>'. $row->className ."</option>";;
                                                        }
                                                        
                                                    }
                                                    ?>
                                                </select> 
                                            </td>
                                            <!--<td> <?php //echo $list_item->site_name; ?></td>-->
                                            <td>
                                            
                                            <button type="button" value="addLines" id="eraseLine" name="eraseLine" class="btn btn-sm pull-right " onclick="DeleteRow(this);"><i style="color:#0073b7;" class="fa fa-trash fa-lg"></i></button>                                             
                                            </td>


                                            <td style="display:none;"> <input type="hidden" value="<?php echo htmlentities($list_item->id); ?>" name="id<?php echo $i; ?>" id="id<?php echo $i; ?>" /></td>

                                                <?php
                                                if($this->serialTracking){?>
                                            <td>
                                                <button onclick="selectSerial('<?php echo $i; ?>');" type="button" name="serial_add<?php echo $i;?>"  id="serial_add<?php echo $i;?>" class="btn btn-info btn-flat"><i class="fa fa-plus"></i></button>
                                                <input type="hidden" name="serial_list<?php echo $i;?>" id="serial_list<?php echo $i;?>" value="<?php echo $serialList;?>"/>
                                                <input type="hidden" name="serialized_<?php echo $i;?>" id="serialized_<?php echo $i;?>" value="<?php echo $serialized;?>"/>
                                            </td>
                                                <?php } ?>
                                        </tr>
                                        <?php
                                        $i++;
                                    }
                                }
                                ?>
                            </tbody>
                        </table> 
                    </div>
                    </br>
                    </br>
                    <div class="col-sm-2 pull-right">
                        <div class="form-group-sm col-sm-12 no-padding">
                            <button type="button" value="addLines" id="addLines" name="addLines" class="btn btn-sm btn-success pull-right "><i class="fa fa-eraser"></i> Add Lines</button>
                        </div>
                    </div>
                </div>
            </div>
                
            <div class="panel panel-body col-sm-12">
                <!--End of Output table -->
                <div class="" >
                    <div class="col-sm-8 btn-toolbar pull-right " > 
                        <input type="hidden"   class="form-control"  name="rowCount" id="rowCount" >   
                        <input type="hidden" value=""  class="form-control"  name="tblRWcount" id="tblRWcount" >   
                        <input type="hidden"   class="form-control"  name="rowCount2" id="rowCount2" >   
                        <input type="hidden" value=""  class="form-control"  name="tblRWcount2" id="tblRWcount2" >   

                        <button type="reset" value="reset" name="reset" class="btn btn-warning pull-right "><i class="fa fa-eraser"></i> Reset</button>
                        <button type="submit" value="print_preview" id="print_preview" onclick="document.getElementById('transfer').target=''"  name="print_preview" class="btn btn-default pull-right  "><i class="fa fa-print" style="position: static"></i>Print</button>

                        <a  data-toggle="modal" data-target="#confirmModal"  class="btn btn-danger pull-right  "><i class="fa fa-arrow-circle-up" style="position: static"></i>&nbsp; Delete</a>
                        
                        <button type="submit" id="update" value="update" onclick="document.getElementById('transfer').target=''" name="update" class="btn bg-purple pull-right"><i class="fa fa-arrow-circle-up" style="position: static"></i>&nbsp; Update</button>
                            
                        
                    </div> 
                </div>  
            </div>    
        </form>
                
            <script>
                window.onload = function () {
                    var tableSize = $('#tabl tbody tr').length;

                    $('#rowCount').hide();
                    $('#tblRWcount').val(tableSize);
                    $('#tblRWcount2').val(tableSize);
                    $('#rowCount').val(tableSize);

                    document.getElementById("tblRWcount").value = tableSize;
                    document.getElementById("cr_dr0").value = 'Cr';
                    document.getElementById("notes").value = 'Opening Balance';
                    var bal = 0;
                    $('#amount0').val(bal.toLocaleString('en-US', {minimumFractionDigits: 2}));


                }

                var item_row = $('#tabl tbody tr').length - 1; // get the length of thr table



                $('#addLines').click(function () {
                    item_row++;
                    //alert(item_row);
                    var table = document.getElementById("tabl");
                    var row = table.insertRow(item_row + 1);
                    $("#tabl tbody").append(row);
                    var cell1 = row.insertCell(0);
                    var cell2 = row.insertCell(1);
                    var cell3 = row.insertCell(2);
                    var cell4 = row.insertCell(3);
                    var cell5 = row.insertCell(4);
                    var cell6 = row.insertCell(5);
                    var cell7 = row.insertCell(6);
                    var cell8 = row.insertCell(7);

                    cell6.hidden=true;
                    cell8.hidden=true;

                    <?php if($this->serialTracking){?>
                    var cell9 = row.insertCell(8);
                    <?php } ?>

        //                        var cell8 = row.insertCell(7);
                    var php0 = "<?php
                                for ($i = 0; $i < count($itemCodes)-1; $i++) {
                                    echo "<option value='" . $itemCodes[$i]['value'] . "'>" . $itemCodes[$i]['text'] . "</option>";
                                }
                                ?>";
                    var php1 = "<?php
                                foreach ($classlist as $row) {
                                    echo "<option value='" . $row->className . "'>" . $row->className  . "</option>";
                                }
                                ?>";
                                        
                    cell1.innerHTML = "<select onchange='getItemCost(this.value," + (item_row) + "," + '"trns"' + ");' class='selectize' name='item_trns" + (item_row) + "' id='item_trns" + (item_row) + "' style='width: 100%;height:30px;'  ><option value=''></option><option value=''>Advance Search</option>" + php0 + "</select>";
                    cell2.innerHTML = "<input type='text' class='form-control-sm' name='description_trns" + (item_row) + "' id='description_trns" + (item_row) + "'  style='width: 100%;height:30px; ' >";
                    cell3.innerHTML = "<input type='text' name='onHand_trns" + (item_row) + "' class='form-control-sm ab' id='onHand_trns" + (item_row) + "'  style='width: 100%;height:30px;text-align:center' onchange='footerTotAmount(" + (item_row) + ");'/> ";

                    cell4.innerHTML = "<input type='text' name='unit_trns" + (item_row) + "' class='form-control-sm ab' id='unit_trns" + (item_row) + "'  style='width: 100%;height:30px;text-align:center' onchange='footerTotAmount(" + (item_row) + ");'/> ";
        //                        cell5.innerHTML = "<input type='text' id='unit_trns" + (item_row) + "' name='unit_trns" + (item_row) + "' class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width:100%;' />";
                    cell5.innerHTML = "<input type='number' min='1'  id='qty_trns" + (item_row) + "' name='qty_trns" + (item_row) + "'  value='1'  class='form-control-sm' rows='1' placeholder='' style='font-size: 9;width:100%;height:30px;text-align: center;' />";
        //                        cell6.innerHTML = "<input type='text' id='cost_input" + (item_row) + "' name='cost_input" + (item_row) + "' class='form-control-sm'  placeholder='' style='font-size: 9;width:80px;text-align: right;' />";
        //                        cell7.innerHTML = "<input type='text' id='amount_input" + (item_row) + "' name='amount_input" + (item_row) + "' class='form-control-sm' rows='1'   placeholder='' style='font-size: 9;width:80px;text-align: right;' />";
                    cell6.innerHTML = "<select  name='class" + (item_row) + "' id='class" + (item_row) + "' style='width: 100%;'  ><option value=''></option>" + php1 + "</select>";
                    cell7.innerHTML = '<button type="button" value="addLines" id="eraseLine" name="eraseLine" class="btn btn-sm pull-right " onclick="$(this).parent().closest(' + "'tr'" + ').fadeOut();$(this).closest(' + "'tr'" + ').find(' + "'select'" + ').val(' + "''" + ');"><i style="color:#0073b7;" class="fa fa-trash fa-lg"></i></button>';


                    <?php if($this->serialTracking){?>
                    cell9.innerHTML    =   '<button onclick="selectSerial(' + (item_row ) + ');" type="button" name="serial_add' + (item_row ) + '"  id="serial_add' + (item_row ) + '" class="btn btn-info btn-flat"><i class="fa fa-plus"></i></button> <input type="hidden" name="serial_list' + (item_row ) + '" id="serial_list' + (item_row ) + '" /><input type="hidden" name="serialized_' + (item_row ) + '" id="serialized_' + (item_row) + '" />';
                    <?php } ?>


                    var tableSize = $('#tabl tbody tr').length;

                    $('#rowCount').hide();
                    $('#tblRWcount').val(tableSize);
                    $('#tblRWcount2').val(tableSize);
                    $('#rowCount').val(tableSize);

        //                        alert(item_row);
                    document.getElementById("tblRWcount").value = item_row;
                    changerGridClass();
                    refreshAllSelect();
                });
                $('.selectize').select2();

                // End of second add line onclick
                function dataTBLsetDecimal_amount(no) {
                    var amount = document.getElementById('amount_input' + no).value;
                    document.getElementById("amount_input" + no).value = '';
                    amount = accounting.formatNumber(amount, 2, ",");
                    document.getElementById("amount_input" + no).value = amount;
                }

                function dataTBLsetDecimal_amount_output(no) {
                    var amount = document.getElementById('amount_output' + no).value;
                    document.getElementById("amount_output" + no).value = '';
                    amount = accounting.formatNumber(amount, 2, ",");
                    document.getElementById("amount_output" + no).value = amount;
                }

                function getItemCost(id, id2, id3) {
                    
                    var from_site   =   document.getElementById('from_site').value;
                    
                    done=1;
                        if(document.getElementById("from_site").value==""){
                            document.getElementById("item_" + id3 + id2).value ="" ;
                        $("#errorshow").fadeIn();
                        $("#errormsg").html("Please select from site");
                        $("#errorshow").fadeOut(5000);
                        done=0;
                        return false;
                    }
                    
                    if(done==1){
                    $.get("<?php echo base_url(); ?>Get_item_data/getInvoiceData?id=" + id+"&site="+from_site, function (data, status) {
                        var total;

                        var response = data.split(",");
                        total = accounting.formatNumber(response[0], 2, ",");
        //                            document.getElementById("cost_" + id3 + id2).value = total;
                        document.getElementById("onHand_" + id3 + id2).value = response[1];
                        document.getElementById("description_" + id3 + id2).value = response[2];
        //                           document.getElementById("unit_" + id3 + id2).value = response[3];
                        document.getElementById("onHand_" + id3 + id2).disabled = "true";
        //                            if (id3 == "input") {
                            document.getElementById("qty_"+id3 + id2).max = parseInt(response[1]);
        //                            }
                        var qty = parseFloat(document.getElementById("qty_" + id3 + id2).value);
                        var cost = parseFloat(document.getElementById("cost_" + id3 + id2).value.replaceAll(",", ""));

                        total = accounting.formatNumber((qty * cost), 2, ",");

                        document.getElementById("amount_" + id3 + id2).value = total;
                        <?php
                        if($this->serialTracking){?>
                        document.getElementById('serialized_' + ud2).value = response[3];
                        <?php } ?>
        //                            if (id3 == "input") {
        //                                setQtyAndAmount(id2);
        //                            } else {
        //                                setQtyAndAmount2(id2);
        //                            }
                    });
                }
                }
                
                function validateForm(){

                    if (validateDate()) {

                    } else {
                        return false;
                    }

                    var tableSize = $('#tabl tbody tr').length;
                    var done=0;
                    for ($i = 0; $i < tableSize; $i++) {
                            var item2 = document.getElementById("item_trns" + $i).value;
                            
                        if (item2 != "") {
                            done=1;

                        } else {
                            continue;
                        }
                    
                    }
                    
                    if(done==1){

        }else{
        $("#errorshow").fadeIn();
        $("#errormsg").html("Please select at least one item to submit");
        $("#errorshow").fadeOut(5000);
        done=0;
        return false;
        }

        if(document.getElementById("from_site").value==""){
        $("#errorshow").fadeIn();
        $("#errormsg").html("Please select from site");
        $("#errorshow").fadeOut(5000);
        done=0;
        return false;
        }

        if(document.getElementById("to_site").value==""){
        $("#errorshow").fadeIn();
        $("#errormsg").html("Please select from site");
        $("#errorshow").fadeOut(5000);
        return false;
        }

        if(done==1){

                    return true;        
                }
        }
                String.prototype.replaceAll = function (search, replacement) {
                    var target = this;
                    return target.split(search).join(replacement);
                };


                $(function() {
                    var isOnDateCon = '<?PHP echo $isCheckckb; ?>';
                    /*Develop by Dinesh Lakmal
                        * 2017-06-22*/
                    if(isOnDateCon == '1'){
                        $('.date-picker').datepicker({
                            format: 'yyyy-mm-dd',
                            startDate: '-<?PHP echo $backDate; ?>d',
                            endDate: '+<?PHP echo $forwardDate; ?>d',
                            autoclose: true
                        });
                        $('#dateConIcon').attr('class','fa fa-circle text-success');
                        $('#dateConWord').html('Date Control is Active.');

                    }else{

                        $('#dateConIcon').attr('class','fa fa-circle text-danger');
                        $('#dateConWord').html('Date Control is Inactive.');
                    }

                });

                function DeleteRow(element){
                    console.log(element);
                    $(element).parent().closest('tr').fadeOut();                                             
                    $(element).closest('tr').find('select').val('');
                    $(element).closest('tr').find('input').not('[name^="id"]').val('');
                    refreshAllSelect();
                }

            </script>




                <!--*************************end of creating your amazing application!********************-->
    <div class="apnel-footer">
        <!--Footer-->
    </div><!-- /.box-footer-->

</section><!-- /.content -->
</div> <!-- /.content-wrapper -->

 <div class="modal fade" id="confirmModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Delete Stock Transfer</h4>
        </div>
        <div class="modal-body">
          <p>Are you sure you want to delete this stock transfer ?.</p>
        </div>
        <div class="modal-footer">
		  <a href='<?php echo base_url(); ?>Stock_transfer_con/Delete/<?php echo $idmain; ?>'><button type="button" class="btn btn-danger" >YES</button></a>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>


  <script>
    var lockdate = "";
    var locked = "";

    <?php
    if (isset($this->lockeddate[0])) {
        echo "lockdate='" . $this->lockeddate[0]->lockdate . "';";
        echo "locked='" . $this->lockeddate[0]->status . "';";
    }
    ?>

    function parseDate(str) {
        var mdy = str.split('-');
        return new Date(mdy[0], mdy[1] - 1, mdy[2]);
    }

    function datediff(first, second) {
        return Math.round((second - first) / (1000 * 60 * 60 * 24));
    }

    function validateDate() {

        var dt = new Date();

        var dt2 = dt.getFullYear() + "-" + (dt.getMonth() + 1) + "-" + dt.getDate();
        var dt1 = $("#transfer_date").val();
        var diff = datediff(parseDate(dt2), parseDate(dt1));

        if (diff < 0) {
            /*$("#errorModal2").modal("show");
            document.getElementById("errormodal2").innerHTML = "You cannot backdate the transaction";

            $('#date').datepicker("setDate", dt2);
            return false;*/
        }

        var date = document.getElementById("transfer_date").value;
        if (date < lockdate && locked == 1) {
            $("#errorModal2").modal("show");
            document.getElementById("errormodal2").innerHTML = "Period Locked. Changes prior to and including " + lockdate + " are not permitted";

            return false;
        } else {
            return true;
        }

    }
</script>
<div id="errorModal2" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Validation Error</h4>
            </div>
            <div class="modal-body" id="errormodal2" style="text-align: center;">
                <p></p>
            </div>
            <div class="modal-footer">
                <center>
                    <button type="button" class="btn btn-info" data-dismiss="modal">OK</button>
                </center>
            </div>
        </div>

    </div>
</div>

<div id="errorModal" class="modal fade" role="dialog">
    <div class="modal-dialog" style="border:8px solid #222d32;">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header " style="background:#222d32;color:white;">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Warning</h4>
            </div>
            <div class="modal-body" id="errormodal" style="text-align: center;">
                <p></p>
            </div>
            <div class="modal-footer">
                <center>
                    <button type="button" class="btn btn-info" data-dismiss="modal">OK</button>
                </center>
            </div>
        </div>

    </div>
</div>