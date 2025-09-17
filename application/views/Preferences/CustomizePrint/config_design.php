<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="<?php echo base_url('assets/js/dragtable.js');?>"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.contextMenu.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.contextMenu.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-contextmenu/2.7.1/jquery.ui.position.js"></script>
<div class="content-wrapper">
  <section class="content-header">
    <div class="col-sm-4">
      <h1 class="heading-h1">
        <i class="fa  fa-list -alt fa-fw"></i>
        Configuration Print
      </h1>
    </div>
    <div class="col-sm-6 pull-right" style="text-align: right">
      <label for="view_report"  class="btn btn-info btn-flat"><i class="fa fa-list "></i> View Report</label>
      <button type="button" data-table-landspace="1" data-table="table_report" data-table-cols="11" data-table-export-name="AP Aging Details As Of - <?php echo $to ?> <?php echo !empty($cus)? $cus:'' ?>" data-table-export-heading="AP Aging Details As Of - <?php echo $to ?> <?php echo !empty($cus)? '('.$cus.')':'' ?>" value="create_report" name="create_report" class="pdf-export btn bg-purple btn-flat"><i class="fa fa-file-pdf-o"></i> Create PDF</button>
      <button type="button"  data-table="table_report" data-table-cols="11" data-table-export-name="AP Aging Details As Of - <?php echo $to ?> <?php echo !empty($cus)? $cus:'' ?>" data-table-export-heading="AP Aging Details As Of - <?php echo $to ?> <?php echo !empty($cus)? '('.$cus.')':'' ?>"  value="create_excel" name="create_excel" class="excel-export btn bg-olive btn-flat"><i class="fa fa-file-pdf-o"></i> Create Excel</button>
      <label for="reset_form" class="btn btn-warning btn-flat"><i class="fa fa-arrow-circle-up"></i> Reset</label>
    </div>
  </section>
  <div class="clearfix"></div>

  <!-- Main content -->
  <section class="content">
    <div class="sys-notifications">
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
    </div>
    <div class="panel panel-primary">
      <div class="">
          <div class="clearfix"></div>
          <div class="panel-body well">
            <h3>Configuration Print Format</h3>


              <div class="col-sm-12">
                  <div id="printMe">
                  <div class="col-sm-8 no-padding" id="print" style="background: #FFF;height:27.8cm;width:21cm;">

                      <style>
                          #print{
                              font-family: "Times New Roman";
                          }
                          table thead tr th {
                              background-color: #3c8dbc !important;
                              color: #fff;
                              font-size:13px;
                          }
                          #print .autoo{
                              position: absolute !important;
                              width: 30px ;
                              height: 30px;
                          }
                          .compimg2{
                              width:100%;
                              height:100%;
                          }
                          .hh1{
                              font-size:40px;
                              width:auto;
                          }
                          .hh2{
                              font-size:35px;
                              width:auto;
                          }
                          .hh3{
                              font-size:30px;
                              width:auto;
                          }
                          .hh4{
                              font-size:25px;
                              width:auto;
                          }
                          .hh5{
                              font-size:20px;
                              width:auto;
                          }
                          .p{
                              font-size:12px;
                              width:auto;
                          }
                          .line{
                              height: 20px;
                              background: transparent;
                              border-top: 1px solid #000;
                              width:auto;
                          }
                          .rect{
                              height: 20px;
                              background: transparent;
                              border: 1px solid #000;
                              width:auto;
                          }
                          .circle{
                              height: 20px;
                              background: transparent;
                              border: 1px solid #000;
                              border-radius: 50%;
                              width:auto;
                          }
                          #print div{
                              overflow: hidden;
                              word-wrap: break-word;
                          }
                      </style>
                  </div>
                  </div>

                  <div class="col-sm-3">
                      <button onclick="PrintElem('printMe');">ASDASD</button>
                      <button class="btn btn-primary btn-flat" onclick="saveTemplate();">Save Template</button>

                      <div class="form-group">
                          <label class="control-label">Saved Templates</label>
                          <select class="form-control selectize" id="saved_templates" onchange="bringTemplate(this.value);">
                              <option value=""></option>
                              <?php
                                foreach ($previousList as $row){
                                    ?>
                                <option value="<?php echo $row->template_uid;?>"><?php echo $row->template_name;?></option>
                              <?php
                                }
                              ?>
                          </select>
                      </div>

                      <div class="box box-solid">
                          <div class="box-header with-border">
                              <h3 class="box-title">Components</h3>

                              <div class="box-tools">
                                  <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                                  </button>
                              </div>
                          </div>
                          <div class="box-body no-padding">
                              <ul class="nav nav-pills nav-stacked">
                                  <li><a href="#" data-name="hh1" class="input_comp"><i class="fa fa-font"></i> Heading 1</a></li>
                                  <li><a href="#" data-name="hh2" class="input_comp"><i class="fa fa-font"></i> Heading 2</a></li>
                                  <li><a href="#" data-name="hh3" class="input_comp"><i class="fa fa-font"></i> Heading 3</a></li>
                                  <li><a href="#" data-name="hh4" class="input_comp"><i class="fa fa-font"></i> Heading 4</a></li>
                                  <li><a href="#" data-name="hh5" class="input_comp"><i class="fa fa-font"></i> Heading 5</a></li>
                                  <li><a href="#" data-name="p" class="input_comp"><i class="fa fa-font"></i> Paragraph</a></li>
                                  <li><a href="#" data-name="rect" class="input_comp"><i class="fa fa-stop"></i> Rectangle</a></li>
                                  <li><a href="#" data-name="circle" class="input_comp"><i class="fa fa-circle"></i> Circle</a></li>
                                  <li><a href="#" data-name="line" class="input_comp"><i class="fa fa-line"></i> Line</a></li>
                                  <li><a href="#" data-name="comp_logo" class="input_comp"><i class="fa fa-image"></i> Company Logo</a></li>

                                  </li>
                              </ul>
                          </div>
                          <!-- /.box-body -->
                      </div>
                      <div class="box box-solid">
                          <div class="box-header with-border">
                              <h3 class="box-title">Text Data</h3>

                              <div class="box-tools">
                                  <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                                  </button>
                              </div>
                          </div>
                          <div class="box-body no-padding">
                              <ul class="nav nav-pills nav-stacked">
                                  <?php
                                    foreach ($text_fields as $key=>$value){
                                    ?>

                                        <li><a href="#" data-name="p" data-config="{<?php echo $key;?>}" data-field-value="<?php echo $value;?>" class="input_comp"><i class="fa fa-font"></i> <?php echo $key;?></a></li>
                                  <?php
                                    }

                                  ?>
                                  </li>
                              </ul>
                          </div>
                          <!-- /.box-body -->
                      </div>

                      <div class="box box-solid">
                          <div class="box-header with-border">
                              <h3 class="box-title">Data Sets</h3>

                              <div class="box-tools">
                                  <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                                  </button>
                              </div>
                          </div>
                          <div class="box-body no-padding">
                              <ul class="nav nav-pills nav-stacked">
                                  <?php
                                    foreach ($data_sets as $key=>$value){

                                    ?>

                                        <li><a href="#" data-name="datasettable" data-config="{<?php echo $key;?>}" data-fields="<?php foreach ($value as $key2=>$row2){echo "{".$key2."},";};?>" class="input_comp"><i class="fa fa-font"></i> <?php echo $key;?></a></li>
                                  <?php
                                    }

                                  ?>
                                  </li>
                              </ul>
                          </div>
                          <!-- /.box-body -->
                      </div>

                  </div>
              </div>
    </div>
  </div>

</div><!-- /.box -->

</div><!-- /.box-body -->
<div class="apnel-footer">
  <!--Footer-->
</div><!-- /.box-footer-->
</div><!-- /.box -->

</section><!-- /.content -->
</div> <!-- /.content-wrapper -->

<script>
    var last_select_obj;
$(document).ready(function(){
  $('.selectize').select2();
    $("body").addClass('sidebar-collapse');
    initMovable();
});

function initMovable() {

   // $("#print img").draggable({ containment: "#print" });
    $("#print div").draggable({ containment: "#print" });
    $("#print div table tr").sortable();
    $("#print div ").resizable({

        containment: "#print"

    });

  /*  $("#print img ").resizable({
        containment: "#print"
    });*/
}
function destroyInitMovable() {
    $(".ui-draggable").draggable("destroy");
    $(".ui-resizable").resizable("destroy");
}
$(".input_comp").on('click',function () {
    var html_op;

    var textVal     =   $(this).data('config');


    if(textVal=='' || textVal==null){
        textVal =   'Test';
    }
    if($(this).data('name')=="hh1"){html_op="<div class='hh1 autoo'>"+textVal+"</div>";}
    if($(this).data('name')=="hh2"){html_op="<div class='hh2 autoo'>"+textVal+"</div>";}
    if($(this).data('name')=="hh3"){html_op="<div class='hh3 autoo'>"+textVal+"</div>";}
    if($(this).data('name')=="hh4"){html_op="<div class='hh4 autoo'>"+textVal+"</div>";}
    if($(this).data('name')=="hh5"){html_op="<div class='hh5 autoo'>"+textVal+"</div>";}
    if($(this).data('name')=="p"){html_op="<div class='p autoo'>"+textVal+"</div>";}
    if($(this).data('name')=="rect"){html_op="<div class='rect autoo'></div>";}
    if($(this).data('name')=="line"){html_op="<div class='line autoo'></div>";}
    if($(this).data('name')=="circle"){html_op="<div class='circle autoo'></div>";}
    if($(this).data('name')=="comp_logo"){html_op="<div class='compimg autoo'><img class='compimg2' src='<?php echo base_url('assets/img/logo/mislogo.jpg?nocache='.sha1($_SESSION['time'])); ?>'/></div>";}

    if($(this).data('name')=="datasettable"){
        var dataFields =   $(this).data('fields');
        var dataconfig =   $(this).data('config');
        dataFields      =   dataFields.split(',');

        var onecolSize      =   100/dataFields.length;
        html_op="<div class='datasettable autoo'>";

        html_op+="<table data-dataset='"+dataconfig+"' class='table sortable' style='width:100%'><thead><tr>";

        for(var x=0;x<dataFields.length;x++){
            html_op +=  "<th style='width:"+onecolSize+"%;' data-colname="+dataFields[x]+">"+dataFields[x]+"</th>"
        }

        html_op+="</tr><table>";


    }


    $("#print").append(html_op);
    destroyInitMovable();
    initMovable();
})
$(function() {
    $.contextMenu({
        selector: '#print div',
        callback: function(key, options) {
            last_select_obj =   this;

            setObjState(this,key);
        },
        items: {
            "edit": {name: "Edit", icon: "edit"},
            "delete": {name: "Delete", icon: "delete"},
            "copy & paste": {name: "Copy & Paste", icon: "delete"},
        }
    });

});
$(function() {
    $.contextMenu({
        selector: '#print div table tr th',
        callback: function(key, options) {
            last_select_obj =   this;

            setObjState(this,key);
        },
        items: {
            "edittbltr": {name: "Edit", icon: "edit"},
            "deletetbltr": {name: "Delete", icon: "delete"},
        }
    });

});
/*$(function() {
    $.contextMenu({
        selector: '#print img',
        callback: function(key, options) {
            last_select_obj =   this;

            setObjState(this,key);
        },
        items: {
            "delete": {name: "Delete", icon: "delete"},
            "copy & paste": {name: "Copy & Paste", icon: "delete"},
        }
    });

});*/

function setObjState(obj,key) {
    if(key=='delete'){
        $(obj).remove();
    }
    if(key=='deletetbltr'){
        $(obj).remove();
    }
    if(key=='edit' || key=='edittbltr'){
        $("#cust_text").val($(obj).text());
        $("#cust_color").val(rgb2hex($(obj).css('color')));
        $("#cust_fz").val(($(obj).css('font-size').replace("px","")));
        $("#cust_wd").val(($(obj).css('width').replace("px","")));
        $("#cust_ta").val(($(obj).css('text-align')));
        $("#cust_ml").val(($(obj).data('table-maxcols')));
        $("#custModal").modal('show');
    }
    if(key=='copy & paste'){
       destroyInitMovable();
        $("#print").append($(obj).eq(0).clone().removeClass('context-menu-active ui-draggable ui-draggable-handle ui-resizable'));

        initMovable();
    }
}
function rgb2hex(rgb) {
        rgb = rgb.match(/^rgb\((\d+),\s*(\d+),\s*(\d+)\)$/);
        function hex(x) {
            return ("0" + parseInt(x).toString(16)).slice(-2);
        }
        return "#" + hex(rgb[1]) + hex(rgb[2]) + hex(rgb[3]);
    }

function setLastObjCustomize() {
    if(!last_select_obj.hasClass('datasettable')){
        $(last_select_obj).text($("#cust_text").val());
        $(last_select_obj).css('color',($("#cust_color").val()));
        $(last_select_obj).css('font-size',($("#cust_fz").val()+ "px"));
        $(last_select_obj).data('table-maxcols',($("#cust_ml").val()));
        $(last_select_obj).css('text-align',($("#cust_ta").val()));
        $(last_select_obj).css('width',($("#cust_wd").val()+ "px"));
    }

    destroyInitMovable();
    initMovable();
}
    function PrintElem(elem)
    {
        var mywindow = window.open('', 'PRINT', 'height=400,width=600');

        mywindow.document.write('<html><head><title>' + document.title  + '</title>');
        mywindow.document.write('<link href="https://erplanka.com/erp_demo/assets/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />');
        mywindow.document.write('<link href="https://erplanka.com/erp_demo/assets/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />');
        mywindow.document.write('<link href="https://erplanka.com/erp_demo/assets/css/AdminLTE.css" rel="stylesheet" type="text/css" />');
        mywindow.document.write("<script>window.onload=function () {window.print();}<\/script>");
        mywindow.document.write('</head><body >');
        mywindow.document.write(document.getElementById(elem).innerHTML);
        mywindow.document.write('</body></html>');

        mywindow.document.close(); // necessary for IE >= 10
        mywindow.focus(); // necessary for IE >= 10*/

       // mywindow.print();

        //mywindow.close();

        return true;
    }

    function saveTemplate() {
        if($("#saved_templates").val()==''){
            var fileSaveName    =   prompt("Enter File Name");
        }else{
            var fileSaveName=$("#saved_templates").val()
        }

        if(fileSaveName!='' && fileSaveName!=undefined && fileSaveName!=null){
            $.ajax({
                url: '<?php echo base_url("Customize_print_format/save_print_format"); ?>',
                type: 'POST',
                data: {
                    "html": $("#printMe").html(),
                    "saved_templates": $("#saved_templates").val(),
                    "name": fileSaveName,
                },
                success: function (data) {
                    var json_vals   =   JSON.parse(data);

                    if(json_vals["result"]=="success"){
                        alert("Saved Successfully");
                    }else{
                        alert("Error Try Again");
                    }
                }
            });
        }
    }
    function bringTemplate(fileSaveName) {
        var confirmLoad    =   confirm("Are you sure you want to load?");
        if(confirmLoad){
            $.ajax({
                url: '<?php echo base_url("Customize_print_format/get_print_format"); ?>',
                type: 'POST',
                data: {
                    "name": fileSaveName,
                },
                success: function (data) {
                    var json_vals   =   JSON.parse(data);

                    $("#printMe").html(json_vals['html']);
                    $("#printMe div").removeClass('context-menu-active ui-draggable ui-draggable-handle ui-resizable');
                    $("#printMe .autoo div").remove();
                    destroyInitMovable();
                    initMovable();
                }
            });
        }
    }
</script>



<div id="custModal" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Customize</h4>
            </div>
            <div class="modal-body">
                <div class="col-sm-12">
                <div class="col-sm-6">
                    <div class="form-group">
                        <label class="label-control">Text</label>
                        <input type="text" class="form-control" name="cust_text" id="cust_text" placeholder="Customized text"/>
                    </div>
                    <div class="form-group">
                        <label class="label-control">Color</label>
                        <input type="color" class="form-control" name="cust_color" id="cust_color" placeholder="Customized Color"/>
                    </div>
                    <div class="form-group">
                        <label class="label-control">Font Size (Px)</label>
                        <input type="number" class="form-control" name="cust_fz" id="cust_fz" placeholder="Customized Font Size"/>
                    </div>
                    <div class="form-group">
                        <label class="label-control">Max Table Lines</label>
                        <input type="number" class="form-control" name="cust_ml" id="cust_ml" placeholder="Only For Tables"/>
                    </div>
                    <div class="form-group">
                        <label class="label-control">Width</label>
                        <input type="number" class="form-control" name="cust_wd" id="cust_wd" placeholder="Width"/>
                    </div>
                    <div class="form-group">
                        <label class="label-control">Text Align</label>
                        <select  class="form-control" name="cust_ta" id="cust_ta">
                            <option value=""></option>
                            <option value="Right">Right</option>
                            <option value="Left">Left</option>
                            <option value="Center">Center</option>
                        </select>
                    </div>

                </div>


                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="setLastObjCustomize();" class="btn btn-default" data-dismiss="modal">Change</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>