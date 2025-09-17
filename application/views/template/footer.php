<?PHP $this->load->view('template/common_modals');?>
<style>


.notification{
  display: none;  /* To initially hide the notification .... can be commented if not required.  */
}

/* To dim the background Elements */

.dark-back{
  position: fixed;
  z-index: 2;
  top: 0px;
  opacity: 0.9;
  background-color: black;
  width: 100%;
  height: 100%;
}

/* The Notification body */

.win8-notif-body{
  position: fixed;
  z-index: 3;
  top:30%;
  margin: 0px 0px 0px 0px;
  text-align: left;
  min-height: 20%;
  padding: 40px 20% 40px 20%;
  font-family: sans-serif;

}



.win8-notif-body h3{
  font-size: 1.5em;
}


.win8-notifiy-body p{
  font-size: 1em;
}

.win8-notif-button{
  border: solid 2px white;
  padding: 10px;
  min-width: 10%;
  display: block;
  margin-top: 2%;
  margin-left: 2%;
  float: right;
  font-weight: bold;
  margin-bottom: 2%;
}



/*  Various Colors supported by Windows 8.x */

.black{

  background-color: rgb(39, 37, 37);
  color:white;
}

.black button{
  background-color: rgb(66, 60, 60);
  cursor: pointer;
  color: white;
}
.black .win8-notif-body{
  background-color: rgb(39, 37, 37);
  color:white;
}

.black button:hover{
  background-color: rgb(182, 44, 88);
}

.green{

  background-color: rgb(50, 179, 106);
  color:white;
}

.green button{
  background-color: rgb(50, 179, 106);
  cursor: pointer;
  color: white;
}
.green .win8-notif-body{
  background-color: rgb(50, 179, 106);
  color:white;
}

.green button:hover{
  background-color: rgb(29, 92, 56);
}


.teal{

  background-color: 008299;
  color:white;
}

.teal button{
  background-color: 008299;
  cursor: pointer;
  color: white;
}
.teal .win8-notif-body{
  background-color: 008299;
  color:white;
}

.teal button:hover{
  background-color: 00A0B1;
}

.blue{

  background-color: 	2672EC;
  color:white;
}

.blue button{
  background-color: 	2672EC;
  cursor: pointer;
  color: white;
}
.blue .win8-notif-body{
  background-color: 	2672EC;
  color:white;
}

.blue button:hover{
  background-color: 2E8DEF;
}

.purple{

  background-color: 		8C0095;
  color:white;
}

.purple button{
  background-color: 		8C0095;
  cursor: pointer;
  color: white;
}
.purple .win8-notif-body{
  background-color: 		8C0095;
  color:white;
}

.purple button:hover{
  background-color: A700AE;
}

.dark-purple{

  background-color: 		5133AB;
  color:white;
}

.dark-purple button{
  background-color: 		5133AB;
  cursor: pointer;
  color: white;
}
.dark-purple .win8-notif-body{
  background-color: 		5133AB;
  color:white;
}

.dark-purple button:hover{
  background-color: 643EBF;
}

.pink{

  background-color: 		rgb(244, 114, 208);
  color:white;
}

.pink button{
  background-color: 		rgb(244, 114, 208);
  cursor: pointer;
  color: white;
}
.pink .win8-notif-body{
  background-color: 		rgb(244, 114, 208);
  color:white;
}

.pink button:hover{
  background-color: BF1E4B;
}

.red{

  background-color: 		AC193D;
  color:white;
}

.red button{
  background-color: 		AC193D;
  cursor: pointer;
  color: white;
}
.red .win8-notif-body{
  background-color: 		AC193D;
  color:white;
}

.red button:hover{
  background-color: BF1E4B;
}

.orange{

  background-color: 		D24726;
  color:white;
}

.orange button{
  background-color: 		D24726;
  cursor: pointer;
  color: white;
}
.orange .win8-notif-body{
  background-color: 		D24726;
  color:white;
}

.orange button:hover{
  background-color: DC572E;
}

.amber{

  background-color: 		rgb(240, 163, 10);
  color:white;
}

.amber button{
  background-color: 		rgb(240, 163, 10);
  cursor: pointer;
  color: white;
}
.amber .win8-notif-body{
  background-color: 		rgb(240, 163, 10);
  color:white;
}

.amber button:hover{
  background-color: rgb(227, 200, 0);
}

.yellow{

  background-color: 		rgb(227, 200, 0);
  color:white;
}

.yellow button{
  background-color: 		rgb(227, 200, 0);
  cursor: pointer;
  color: white;
}
.yellow .win8-notif-body{
  background-color: 		rgb(227, 200, 0);
  color:white;
}

.yellow button:hover{
  background-color: rgb(240, 163, 10);
}

.brown{

  background-color: 		rgb(130, 90, 44);
  color:white;
}

.brown button{
  background-color: 		rgb(130, 90, 44);
  cursor: pointer;
  color: white;
}
.brown .win8-notif-body{
  background-color: 		rgb(130, 90, 44);
  color:white;
}

.brown button:hover{
  background-color: rgb(240, 163, 10);
}


</style>




<div id="notification" class="notification">

  <div class="win8-notif-body">
    <div class="mid">
      <h3>Warning</h3>
      <p>Quickbalanze Cloud Version Mainly Supports Only on Firefox we recommend you to use Firefox for better performance.</p>
      <a href="http://mozilla.org" target="_blank"><button class="win8-notif-button">DOWNLOAD FIREFOX</button></a>
      <button class="win8-notif-button" onclick="ignoreMsg();">IGNORE</button>
    </div>
  </div>
</div>

<footer class="main-footer">
  <!--        <div class="pull-right hidden-xs">
  <b>Version</b> 2.2.0
</div>-->
<strong>
  <!--Copyright &copy; 2014-2015-->   &nbsp;&nbsp;&nbsp;&nbsp;
    <a href="http://miserp.com/" target="_blank">&copy; Surath Chathuranga</a></strong>&nbsp; All rights reserved.
</footer>

<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
  <!-- Create the tabs -->
  <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
    <li>
      <!--              <a href="#" data-toggle="tab">-->
      <!--<i class="fa fa-home"></i>-->
      <!--</a>-->
    </li>

    <li>
      <!--<a href="#control-sidebar-settings-tab" data-toggle="tab">-->
      <!--<i class="fa fa-gears"></i>-->
      <!--</a>-->
    </li>
  </ul>
  <!-- Tab panes -->
  <div class="tab-content">
    <!-- Home tab content -->
    <div class="tab-pane" id="control-sidebar-home-tab">

    </div><!-- /.tab-pane -->
    <!-- Stats tab content -->
    <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div><!-- /.tab-pane -->
    <!-- Settings tab content -->

  </div>
</aside><!-- /.control-sidebar -->
<!-- Add the sidebar's background. This div must be placed
immediately after the control sidebar -->
<div class="control-sidebar-bg"></div>
</div><!-- ./wrapper -->
<a id="dlink"  style="display:none;"></a>
<table id="newtbl" style="display: none;"></table>
<!-- ChartJS legend-->
<script src="<?php echo base_url('assets/plugins/chartjs/legend.js'); ?>" type="text/javascript"></script>

<!-- Bootstrap 3.3.2 JS -->
<script src="<?php echo base_url('assets/bootstrap/js/bootstrap.min.js'); ?>" type="text/javascript"></script>
<script src="<?php echo base_url('assets/js/jquery.stickytable.min.js'); ?>" type="text/javascript"></script>
<!--<script src="<?php // echo base_url('assets/bootstrap/js/moment.min.js');             ?>" type="text/javascript"></script>-->
<!-- datatables -->
<script src="<?php echo base_url('assets/plugins/datatables/jquery.dataTables.min.js'); ?>" type="text/javascript"></script>
<!--<script src="<?php // echo base_url('assets/plugins/datatables/dataTables.select.min.js'); ?>" type="text/javascript"></script>-->
<!--<script src="<?php // echo base_url('assets/plugins/datatables/jquery-1.11.3.min.js'); ?>" type="text/javascript"></script>-->
<script src="<?php echo base_url('assets/plugins/datatables/dataTables.bootstrap.min.js'); ?>" type="text/javascript"></script>
<!-- SlimScroll -->
<script src="<?php echo base_url('assets/plugins/slimScroll/jquery.slimscroll.min.js'); ?>" type="text/javascript"></script>
<!-- FastClick -->
<script src="<?php echo base_url('assets/plugins/fastclick/fastclick.min.js'); ?>" type="text/javascript"></script>
<!-- AdminLTE App -->
<script src="<?php echo base_url('assets/js/app.min.js'); ?>" type="text/javascript"></script>
<script src="<?php echo base_url('assets/plugins/chartjs/Chart.min.js'); ?>" type="text/javascript"></script>
<!-- <script src="<?php //echo base_url('assets/js/pages/dashboard2.js'); ?>" type="text/javascript"></script> -->

<!-- iCheck 1.0.1 -->
<script src="<?php echo base_url('assets/plugins/iCheck/icheck.min.js');?>"></script>

<!-- AdminLTE for demo purposes -->
<script src="<?php echo base_url('assets/js/demo.js'); ?>" type="text/javascript"></script>
<script src="<?php echo base_url('assets/js/accounting.js'); ?>" type="text/javascript"></script>
<script src="<?php echo base_url('assets/js/nprogress.js'); ?>" type="text/javascript"></script>
<!--<script src="<?php // echo base_url('assets/js/script.js'); ?>" type="text/javascript"></script>-->
<script src="<?php echo base_url('assets/plugins/datepicker/bootstrap-datepicker.js'); ?>"></script>

<!-- Form Validator -->
<script src="<?php echo base_url('assets/bootstrap/js/validator.js'); ?>"></script>
<!-- Animation -->
<script src="<?php echo base_url('assets/js/wow.min.js'); ?>"></script>
<script src="<?php echo base_url('assets/js/form_validations.js?a='.sha1(date("Y-m-d H:i:s"))); ?>"></script>


<script src="<?php echo base_url('assets/bootstrap/js/moment.min.js'); ?>" type="text/javascript"></script>
<!--<script src="<?php // echo base_url('assets/bootstrap/js/validator.js'); ?>" type="text/javascript"></script>-->
<script src="<?php echo base_url('assets/js/daterangepicker.js'); ?>" type="text/javascript"></script>
<!--<script src="<?php // echo base_url('assets/bootstrap/js/validator.js'); ?>"></script>-->
<script src="<?php echo base_url('assets/js/jQueryRotate.2.2.js'); ?>" type="text/javascript"></script>
<script src="<?php echo base_url('assets/js/jspdf.js?a=1'); ?>" type="text/javascript"></script>
<script src="<?php echo base_url('assets/js/jspdf.autotable.js?a=2'); ?>" type="text/javascript"></script>
<script src="<?php echo base_url('assets/js/jspdf.autotable.js?a=2'); ?>" type="text/javascript"></script>
<script src="<?php echo base_url('assets/js/date_range_pickers.js'); ?>?aa=25&b=<?php echo sha1(date("H:i:s"));?>" type="text/javascript"></script>
<script src="<?php echo base_url("");?>assets/js/export_functions3.js?aa=25&b=<?php echo sha1(date("H:i:s"));?>" type="text/javascript"></script>
<script src="<?php echo base_url("");?>assets/js/export_excel.js?aa=25&b=<?php echo sha1(date("H:i:s"));?>" type="text/javascript"></script>
<script src="<?php echo base_url("");?>assets/js/export_pdf.js?aa=25&b=<?php echo sha1(date("H:i:s"));?>" type="text/javascript"></script>
<!--<script src="<?php // echo base_url('assets/js/daterangepicker.js');             ?>" type="text/javascript"></script>-->
<!--<script src="<?php // echo btable-fixed-headerase_url('assets/js/table-fixed-header.js');                ?>" type="text/javascript"></script>-->

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>


var def="green";
function showNotification(color){
  $( "#notification" ).removeClass(def);
  $( "#notification" ).addClass(color);
  def=color;
  $( "#notification" ).fadeIn( "slow" );
  //alert('hi');
  $(".win8-notif-button").click(function(){
    //alert('hi');
    $(".notification").fadeOut("slow");
  });

}
$.fn.serializeControls = function() {
    var data = {};

    function buildInputObject(arr, val) {
        if (arr.length < 1)
            return val;
        var objkey = arr[0];
        if (objkey.slice(-1) == "]") {
            objkey = objkey.slice(0,-1);
        }
        var result = {};
        if (arr.length == 1){
            result[objkey] = val;
        } else {
            arr.shift();
            var nestedVal = buildInputObject(arr,val);
            result[objkey] = nestedVal;
        }
        return result;
    }

    $.each(this.serializeArray(), function() {
        var val = this.value;
        var c = this.name.split("[");
        var a = buildInputObject(c, val);
        $.extend(true, data, a);
    });

    return data;
}
function styleCheckBox() {
    return;
    $(".checkbox .control-primary").uniform({
        radioClass: 'choice',
        wrapperClass: 'border-primary-600 text-primary-800'
    });

    // Danger
    $(".checkbox .control-danger").uniform({
        radioClass: 'choice',
        wrapperClass: 'border-danger-600 text-danger-800'
    });

    // Success
    $(".checkbox .control-success").uniform({
        radioClass: 'choice',
        wrapperClass: 'border-success-600 text-success-800'
    });

    // Warning
    $(".checkbox .control-warning").uniform({
        radioClass: 'choice',
        wrapperClass: 'border-warning-600 text-warning-800'
    });

    // Info
    $(".checkbox .control-info").uniform({
        radioClass: 'choice',
        wrapperClass: 'border-info-600 text-info-800'
    });
}
var baseUrl =   "<?php echo base_url();?>";


jQuery(document).ready(function () {


  <?php

  if (isset($_SERVER['HTTP_USER_AGENT'])) {
    $agent = $_SERVER['HTTP_USER_AGENT'];
  }

  if (strlen(strstr($agent, 'Firefox')) > 0) {

  }else{

    if(!isset($_COOKIE['browsererror'])){
      //	 echo "showNotification('black');";

    }
  }

  ?>

  NProgress.configure({ showSpinner: false , parent: '#processBar' });
  //NProgress.configure({ parent: '#processBar' });
  NProgress.start();
  $('#nprogress .bar').css({'background': '#16a085'});
  $('#nprogress .peg').css({'box-shadow': '0 0 10px #16a085, 0 0 5px #16a085'});
  $('#nprogress .spinner-icon').css({'border-top-color': '#16a085', 'border-left-color': '#16a085'});
  NProgress.done();
  //    NProgress.start();
  //         $(".errorMsg").fadeOut(3000);
  //                $(".information").fadeOut(4000);
  setTimeout(function () {
    $('.information').fadeOut('1500')
  }, 2000);

  $('.date-picker').datepicker({
    autoclose: true
  });
  $('input[name="daterange"]').daterangepicker();
  //                $('.time-picker').timepicker();
  //                Main.init();
  //                FormElements.init();
});

$("#my_data_table").dataTable({order:[[0,"desc"]],searching : true});
$("#my_data_table_po").dataTable({order:[[0,"desc"]], search: '<div class="input-group"><span class="input-group-append" style="padding: 3px!important; border: none;"><span class="glyphicon glyphicon-search" style="margin-top:7px;margin-left:2px;"></span></span>',});
$("#my_data_tablen1").dataTable({order:[[0,"desc"]]});
$('#my_data_table_cus').dataTable({

  "language": {
    search: '<div class="input-group"><span class="input-group-append" style="padding: 3px!important; border: none;"><span class="glyphicon glyphicon-search" style="margin-top:7px;margin-left:2px;"></span></span>',
    searchPlaceholder: 'Search...',
    lengthMenu: '<div class="input-group"><span class="input-group-addon"><span class="glyphicon glyphicon-list"></span></span>_MENU_</div>',
  },
  "paging":   false,
  "ordering": false,
  "info":     false
});
$('#my_data_table_cus2').dataTable({

  "language": {
    search: '<div class="input-group"><span class="input-group-addon" style="padding: 0px!important; border: none;"><span class="glyphicon glyphicon-search"></span></span>',
    searchPlaceholder: 'Search...',
    lengthMenu: '<div class="input-group"><span class="input-group-addon"><span class="glyphicon glyphicon-list"></span></span>_MENU_</div>',
  },
  "paging":   false,
  "ordering": false,
  "info":     false
});
$('#my_data_table_cus3').dataTable({

  "language": {
    search: '<div class="input-group"><span class="input-group-addon" style="padding: 0px!important; border: none;"><span class="glyphicon glyphicon-search"></span></span>',
    searchPlaceholder: 'Search...',
    lengthMenu: '<div class="input-group"><span class="input-group-addon"><span class="glyphicon glyphicon-list"></span></span>_MENU_</div>',
  },
  "paging":   false,
  "ordering": false,
  "info":     false
});
$('#my_data_table_cus4').dataTable({

  "language": {
    search: '<div class="input-group"><span class="input-group-addon" style="padding: 0px!important; border: none;"><span class="glyphicon glyphicon-search"></span></span>',
    searchPlaceholder: 'Search...',
    lengthMenu: '<div class="input-group"><span class="input-group-addon"><span class="glyphicon glyphicon-list"></span></span>_MENU_</div>',
  },
  "paging":   false,
  "ordering": false,
  "info":     false
});
$('#my_data_table_cus5').dataTable({

  "language": {
    search: '<div class="input-group"><span class="input-group-addon" style="padding: 0px!important; border: none;"><span class="glyphicon glyphicon-search"></span></span>',
    searchPlaceholder: 'Search...',
    lengthMenu: '<div class="input-group"><span class="input-group-addon"><span class="glyphicon glyphicon-list"></span></span>_MENU_</div>',
  },
  "paging":   false,
  "ordering": false,
  "info":     false
});
$('#my_data_table_cus6').dataTable({

  "language": {
    search: '<div class="input-group"><span class="input-group-addon" style="padding: 0px!important; border: none;"><span class="glyphicon glyphicon-search"></span></span>',
    searchPlaceholder: 'Search...',
    lengthMenu: '<div class="input-group"><span class="input-group-addon"><span class="glyphicon glyphicon-list"></span></span>_MENU_</div>',
  },
  "paging":   false,
  "ordering": false,
  "info":     false
});
$('#my_data_table_cus7').dataTable({

  "language": {
    search: '<div class="input-group"><span class="input-group-addon" style="padding: 0px!important; border: none;"><span class="glyphicon glyphicon-search"></span></span>',
    searchPlaceholder: 'Search...',
    lengthMenu: '<div class="input-group"><span class="input-group-addon"><span class="glyphicon glyphicon-list"></span></span>_MENU_</div>',
  },
  "paging":   false,
  "ordering": false,
  "info":     false
});
$('#my_data_table_cus8').dataTable({

  "language": {
    search: '<div class="input-group"><span class="input-group-addon" style="padding: 0px!important; border: none;"><span class="glyphicon glyphicon-search"></span></span>',
    searchPlaceholder: 'Search...',
    lengthMenu: '<div class="input-group"><span class="input-group-addon"><span class="glyphicon glyphicon-list"></span></span>_MENU_</div>',
  },
  "paging":   false,
  "ordering": false,
  "info":     false
});

$("#my_data_table1").dataTable();
$("#my_data_table1x").dataTable({order:[[0,"desc"]]});
init_customize_colum('#my_data_table1x','GRN');
$("#my_data_table2x").dataTable({order:[[0,"desc"]]});
init_customize_colum('#my_data_table2x','PO');
$("#my_data_table11x").dataTable({order:[[0,"desc"]]});
init_customize_colum('#my_data_table11x','GRNRETURN');
$("#my_data_table2z").dataTable({order:[[0,"desc"]]});
init_customize_colum('#my_data_table2z','SPO');
$("#my_data_table3x").dataTable({order:[[0,"desc"]]});
init_customize_colum('#my_data_table3x','BILL');
$("#my_data_table4x").dataTable({order:[[0,"desc"]]});
init_customize_colum('#my_data_table4x','PAYBILL');
$("#my_data_table11").dataTable({order:[[0,"desc"]]});
$("#my_data_table2").dataTable({order:[[0,"desc"]]});
$("#my_data_table3").dataTable();
$("#my_data_table4").dataTable({order:[[0,"desc"]]});
$("#my_data_table5").dataTable({order:[[0,"desc"]]});
$("#my_data_table6").dataTable();
$("#my_data_table7").dataTable();
$("#my_data_table8").dataTable();
$("#my_data_table9").dataTable();
$("#my_data_table10").dataTable();

$("#my_data_table12").dataTable();
$("#my_data_table13").dataTable();
$("#my_data_table14").dataTable();
//    $("#my_data_table7").dataTable();
//            $(".select2-class").select2({
////            placeholder: "Select a State",
//                allowClear: true
//            });
//$("#my_data_table_3").dataTable({"bFilter": false});
$('#my_data_table_3').dataTable({
  //        paging: true,
  "bFilter": false,
  "ordering": false,
  paging: false,
  orderable: false,
  //        $("#my_data_table_3").hide();
  "aoColumnDefs": [
    {// this remove the sortable function in columns
      'bSortable': false,
      'aTargets': [1, 2, , 3, 4, 5, 6, 7, 8, 9, 10]
    }]
    //        'bSortable' : false,
    //        'aTargets' : [ 2, 5 ]
  });
  $('#my_data_table_3Update').dataTable({
    "bFilter": false,
    "ordering": false,
    paging: false,
    orderable: false,
    "aoColumnDefs": [
      {// this remove the sortable function in columns
        'bSortable': false,
        'aTargets': [1, 2, , 3, 4, 5, 6, 7, 8, 9, 10]
      }]
    });
    $('#my_data_table_3_bill').dataTable({
      "bFilter": false,
      "ordering": false,
      paging: false,
      orderable: false,
      "aoColumnDefs": [
        {// this remove the sortable function in columns

          'bSortable': false,
          'aTargets': [1, 2, , 3, 4, 5]
        }]
      });


      $('#my_data_table_journal').dataTable({
        //        paging: true,
        "bInfo": false,
        "bFilter": false,
        "ordering": false,
        paging: false,
        orderable: false,
        //        $("#my_data_table_3").hide();
        "aoColumnDefs": [
          {// this remove the sortable function in columns
            'bSortable': false,
            'aTargets': [1, 2, , 3, 4, 5, 6, 7],
          }]
          //        'bSortable' : false,
          //        'aTargets' : [ 2, 5 ]
        });
        function isCheakHavePreviousReconcile() { // this function fire navigation.php page -> bank->Bank Reconciliation link onclick="isCheakHavePreviousReconcile()"
          $.ajax({
            url: '<?php echo base_url("Bank_reconciliation_control/cheak_Previous_Reconcilation"); ?>',
            type: 'POST',
            data: {
              //                "accountName": accountName,
            },
            success: function (data) {
              if (data === 'have previous Reconciliation') {
                $('#model_alertReconcil').modal('show');
              } else if (data === 'Dont have previous Reconciliation') {
                window.location.href = "<?php echo base_url("Bank_reconciliation_control"); ?>";
                //                    window.location.href = "Bank_reconciliation_control/load_Previous_Reconcilation";
              }
            }
          });

        }
        function previousReconcilUserClick_No() {
          //        alert('you click no delete data');
          $.ajax({
            url: '<?php echo base_url("Bank_reconciliation_control/Delete_Previous_Reconcil_Data"); ?>',
            type: 'POST',
            data: {
              //                "accountName": accountName,
            },
            success: function (data) {
              if (data === 'deleteSuccess') {
                //                    $('#model_alertReconcil').modal('show');
                window.location.href = "<?php echo base_url("Bank_reconciliation_control"); ?>";
              }else{
                alert('Error');
              }
            }
          });



        }
        function previousReconcilUserClick_Yes() {
          window.location.href = "<?php echo base_url("Bank_reconciliation_control/load_Previous_Reconcilation"); ?>";

        }

      </script>
      <script>


      var angleSec = 0;
      var angleMin = 0;
      var angleHour = 0;

      $(document).ready(function () {
    /*   $(".date-picker").attr('data-date-format','yyyy-mm-dd');
          $(".date-picker").datepicker('remove');
          $(".date-picker").datepicker();*/
        $('.select2, .selectize').select2();
        $('form').attr('onkeypress','return event.keyCode != 13');
        $('select').not('.select2,.selectize,.dataTables_length select').select2();
        $('form').attr('autocomplete','off');
        $('form').append('<input type="hidden" name="<?php echo $this->security->get_csrf_token_name();?>" id="form_csrf" value="<?php echo $this->security->get_csrf_hash();?>"/>');

        $("#FrmtermsModal_form .form-group").has("#txtDisc_prsnt_frm").css('display','none');
        $("#FrmtermsModal_form .form-group").has("#txtDisc_paid_frm").css('display','none');
        $(".FrmtermsModal .form-group").has("#txtDisc_prsnt_frm").css('display','none');
        $(".FrmtermsModal .form-group").has("#txtDisc_paid_frm").css('display','none');
        $("#seconds").rotate(angleSec);
        $("#minutes").rotate(angleMin);
        $("#hours").rotate(angleHour);

        //--this is use to  all model select search---- by yeshika
        // $('select:not(.normal)').each(function () {
        //         $(this).select2({
        //             dropdownParent: $(this).parent()
        //         });
        //     });

        //By Prakash
        // $('.sidebar-toggle').click(function(){
        //   //  $('.select2, .selectize').select2();
        //    setTimeout(function() {   //calls click event after a certain time
        //       $('.select2, .selectize').select2({ width: 'resolve' });
        //     }, 100);
        // });


      });
      $("button[type=reset]").on('click',function(){

        refreshAllSelect();

        setTimeout(function () {
          $("#searchText").trigger('keyup');
          },200);
      });
      function refreshAllSelect() {

          setTimeout(function () {
              $('select select2-hidden-accessible').not('.select2,.selectize,.dataTables_length select').select2('destroy');
              $('select').not('.select2,.selectize,.dataTables_length select').select2();

              $(".selectize").select2();
          },200);

      }

      $("#addLines").on('click',function () {
          refreshAllSelect();
      });

      // $("body").on('change','#site',function () {
      //     refreshAllSelect();
      // });
      // $("body").on('change','#class',function () {
      //     refreshAllSelect();
      // });

      $('body').on('change','select',function () {

         // refreshAllSelect();
     /*    setTimeout(function () {
             $('select').not('.select2,.selectize,.dataTables_length select').select2();

         },2000);*/


      });
      $('body').on('keydown','textarea',function () {
          if(event.keyCode==13){
              $(this).val($(this).val()+'\n');
          }
      });

      setInterval(function () {

        var d = new Date;

        angleSec = (d.getSeconds() * 6);
        $("#seconds").rotate(angleSec);

        angleMin = (d.getMinutes() * 6);
        $("#minutes").rotate(angleMin);

        angleHour = ((d.getHours() * 5 + d.getMinutes() / 12) * 6);
        $("#hours").rotate(angleHour);

      }, 1000);

      </script>

      <!-- below model is use for insert vendors trough model when add new option selected -->
      <?PHP $this->load->view('vender_list_add_model');?>
      <?PHP // $this->load->view('template/serial_number_model');?>
      <?PHP // $this->load->view('template/batch_number_model'); ?>

    </body>
    </html>

    <script>
    $(function(){
      $('.btn-circle').on('click',function(){
        $('.btn-circle.btn-info').removeClass('btn-info').addClass('btn-default');
        $(this).addClass('btn-info').removeClass('btn-default').blur();
      });

      $('.next-step, .prev-step').on('click', function (e){
        var $activeTab = $('.tab-pane.active');

        $('.btn-circle.btn-info').removeClass('btn-info').addClass('btn-default');

        if ( $(e.target).hasClass('next-step') )
        {
          var nextTab = $activeTab.next('.tab-pane').attr('id');
          $('[href="#'+ nextTab +'"]').addClass('btn-info').removeClass('btn-default');
          $('[href="#'+ nextTab +'"]').tab('show');
        }
        else
        {
          var prevTab = $activeTab.prev('.tab-pane').attr('id');
          $('[href="#'+ prevTab +'"]').addClass('btn-info').removeClass('btn-default');
          $('[href="#'+ prevTab +'"]').tab('show');
        }
      });
    });

    function blockSpecialCharactors(e){
      var k;
      document.all ? k = e.keyCode : k = e.which;
      var test =  ((k > 39 && k < 42) || (k > 42 && k < 49)|| (k > 49 && k < 56) ||(k > 59 && k < 91) || (k > 96 && k < 106)|| (k > 106 && k < 123) || k == 173 || k == 57 || k == 49 || k == 190 || k == 8 || k == 96  || k == 16  || k == 32 || (k >= 50 && k <= 55));
      //                        var test =  ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));

      if(test==false){
        $('#errorMsg').show();
        $('#errorMsg4').show();
        $('#errorMsg10').show();
        document.getElementById('errorMsg').innerHTML = 'Special Characters Not Allowed.';
        document.getElementById('errorMsg').style.color = "Red";
        $('#errorMsg').delay(1000).fadeOut();
        document.getElementById('errorMsg4').innerHTML = 'Special Characters Not Allowed.';
        document.getElementById('errorMsg4').style.color = "Red";
        $('#errorMsg4').delay(1000).fadeOut();
        document.getElementById('errorMsg10').innerHTML = 'Special Characters Not Allowed.';
        document.getElementById('errorMsg10').style.color = "Red";
        $('#errorMsg10').delay(1000).fadeOut();
      }
      return test;

    }
    function blockSpecialCharactors22(e){
      var k;
      document.all ? k = e.keyCode : k = e.which;
      var test =  ((k > 39 && k < 42) || (k > 42 && k < 49)|| (k > 49 && k < 56) ||(k > 59 && k < 91) || (k > 96 && k < 106)|| (k > 106 && k < 123) || k == 173 || k == 57 || k == 49 || k == 190 || k == 8 || k == 96  || k == 16  || k == 32 || (k >= 50 && k <= 55));
      //                        var test =  ((k > 64 && k < 91) || (k > 96 && k < 123) || k == 8 || k == 32 || (k >= 48 && k <= 57));

      if(test==false){
        $('#errorMsg11').show();
        document.getElementById('errorMsg11').innerHTML = 'Special Characters Not Allowed.';
        document.getElementById('errorMsg11').style.color = "Red";
        $('#errorMsg11').delay(1000).fadeOut();
      }
      return test;

    }


    var tableToExcel = (function () {
      var uri = 'data:application/vnd.ms-excel;base64,'
      , template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
      , base64 = function (s) { return window.btoa(unescape(encodeURIComponent(s))) }
      , format = function (s, c) { return s.replace(/{(\w+)}/g, function (m, p) { return c[p]; }) }
      return function (table, name, filename) {
        if (!table.nodeType) table = document.getElementById(table)
        var ctx = { worksheet: name || 'Worksheet', table: table.innerHTML }

        document.getElementById("dlink").href = uri + base64(format(template, ctx));
        document.getElementById("dlink").download = filename;
        document.getElementById("dlink").click();

      }
    })()


    var last_sel_obj;
    var validate_errors = false;
    var check_validate=true;
    $(".validate-form button[type='submit']").on('click',function () {
        last_sel_obj  =   this;
        event.preventDefault();
        $("#warning_submit").modal('show');
    })

    //temperary hide....2021-04-01
    // $(".validate-form").on('submit',function () {
    //     if(validate_errors==true){return;}
    //     if(check_validate==false){return;}
    //     $("#warning_submit").modal('show');
    //     event.preventDefault();
    // })

    function submitFormNoWarning() {
        check_validate=false;
        validate_errors = true;
        $(last_sel_obj).trigger('click');
    }


    var admin_authenticated = false;
  var admin_auth_last_obj;
  var admin_auth_last_btn;
  $('body').on('click', '.auth_admin', function() {

    if (admin_authenticated) {

    } else {
      $("#authAdminModal").modal('show');
      admin_auth_last_obj = this;
      event.preventDefault();
    }
  });

  $('body').on('click', '#admin_auth_submit', function() {
    $(this).html('<i class="fa fa-spinner fa-spin"></i> Authenticating...');
    $(this).prop('disabled', true);
    admin_auth_last_btn = this;
    var admin_username = $("#admin_auth_username").val();
    var admin_password = $("#admin_auth_password").val();

    $.ajax({
      url: '<?php echo base_url(); ?>Admin_auth_con/auth_admin',
      type: 'POST',
      data: {
        "username": admin_username,
        "password": admin_password,
      },
      success: function(data) {
        var json_value = JSON.parse(data);

        if (json_value['result'] == true) {
          admin_authenticated = true;
          // window.location.href = '<?php echo base_url() ?>Mycompany_controll';
          $(admin_auth_last_obj)[0].click();
        } else {
          $(admin_auth_last_btn).html('<i class="fa fa-lock"></i> Authenticate');
          $(admin_auth_last_btn).prop('disabled', false);
          alert("Authentication error, Password not match or username is not an admin");
        }


      }
    });
  });
  var formval = true;
//   $("button[type=submit]").on('mouseup',function(){
// //  var name = $('#update').val();

//     //---------------by PRAKASH-------------------
//     var status = $(this).val();
//     var req = $('select[required="required"]').val();
//     var req2 = $('input[required="required"]').val();

//     var form = $(this).closest('form').attr('onsubmit');
//     // var result = form.replace(/return/g, '');
//     // var result2 = result.replace(/\(|\)/g, '');
//     // var result3 = result2.replace(/;/g, '');
//     // var funcWithDQ = '"'+result3+'"';
//     // var formSubmitFunc = funcWithDQ.replace(/\s/g, '');
//     // var myFunc = window['formSubmitFunc']();
//     // alert(myFunc);


//     if (req == '' || req2 == '') {
//       alert('Please fill out required empty fields!');
//     } else {
//       // alert('not empty');
//         if(status =='update'){
//           $('#successMsgBox').hide();
//           $("#TransConfirmModal2").modal('show');
//         }else if(status =='remove' || status =='delete'){
//           $('#successMsgBox').hide();
//           $("#TransDeleteModal").modal('show');
//         }else if(status =='bill' || status =='grn' || status =='pi' || status =='sales_return' || status =='write_cheak' || status =='purchase_order' || status =='purchase_requestion'){
//           $('#successMsgBox').hide();
//           $("#TransApprovalModal").modal('show');
//         }else if(status =='transfer_to_grn'){
//           $('#successMsgBox').hide();
//         }else{
//           $('#successMsgBox').hide();
//           $("#TransConfirmModal").modal('show');
//         }
//     }

//   //---------------------------------------------


// });



  </script>

  <a id="dlink"  style="display:none;"></a>

  <noscript>
    <style type="text/css">
    .wrapper {display:none !important;}
    </style>
    <div class="noscriptmsg">
      Please Turn on javascript to continue with the web site.
    </div>
  </noscript>

  <div id="TransConfirmModal" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header" style="background: #3c8dbc;color:#FFF">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Attention</h4>
            </div>
            <div class="modal-body" style="text-align: center;padding: 10px">
                <div class="col-sm-2">
                    <i style="font-size: 31px;color:#222" class="fa fa-info-circle"></i>
                </div>
                <div class="col-sm-8">
                    <p style="font-size: 21px;">Your Transaction Submitted Successfully...</p>
                </div>

                <div class="clearfix"></div>

            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn btn-default" data-dismiss="modal">ok</button> -->
            </div>
        </div>

    </div>
</div>

<div id="TransConfirmModal2" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header" style="background: #3c8dbc;color:#FFF">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Attention</h4>
            </div>
            <div class="modal-body" style="text-align: center;padding: 10px">
                <div class="col-sm-2">
                    <i style="font-size: 31px;color:#222" class="fa fa-info-circle"></i>
                </div>
                <div class="col-sm-8">
                    <p style="font-size: 21px;">Your Transaction Updated Successfully...</p>
                </div>

                <div class="clearfix"></div>

            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn btn-default" data-dismiss="modal">ok</button> -->
            </div>
        </div>

    </div>
</div>


<div id="TransDeleteModal" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header" style="background: #d61e1e;color:#FFF">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Attention</h4>
            </div>
            <div class="modal-body" style="text-align: center;padding: 10px">
                <div class="col-sm-2">
                    <i style="font-size: 31px;color:#222" class="fa fa-info-circle"></i>
                </div>
                <div class="col-sm-8">
                    <p style="font-size: 21px;">Your Transaction Deleted Successfully...</p>
                </div>

                <div class="clearfix"></div>

            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn btn-default" data-dismiss="modal">ok</button> -->
            </div>
        </div>

    </div>
</div>

<div id="TransApprovalModal" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header" style="background: #3c8dbc;color:#FFF">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Attention</h4>
            </div>
            <div class="modal-body" style="text-align: center;padding: 10px">
                <div class="col-sm-2">
                    <i style="font-size: 31px;color:#222" class="fa fa-info-circle"></i>
                </div>
                <div class="col-sm-8">
                    <p style="font-size: 21px;">Your Transaction Approved Successfully...</p>
                </div>

                <div class="clearfix"></div>

            </div>
            <div class="modal-footer">
                <!-- <button type="button" class="btn btn-default" data-dismiss="modal">ok</button> -->
            </div>
        </div>

    </div>
</div>



<div id="warning_submit" class="modal fade" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header" style="background: #59625f;color:#FFF">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Attention</h4>
            </div>
            <div class="modal-body" style="text-align: center;padding: 10px">
                <div class="col-sm-2">
                    <i style="font-size: 31px;color:#222" class="fa fa-info-circle"></i>
                </div>
                <div class="col-sm-8">
                    <p style="font-size: 21px;">Are you sure you want to submit?</p>
                </div>

                <div class="clearfix"></div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" onclick="submitFormNoWarning();">Yes</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>

    </div>
</div>

<div id="authAdminModal" class="modal fade" role="dialog">
  <div class="modal-dialog" style="width: 300px;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="background: #676767;color: #FFF;">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Admin Authentication Required</h4>
      </div>
      <div class="modal-body">
        <form action="" method="post">
          <div class="form-group">
            <label class="control-label">Username</label>
            <input type="text" name="admin_auth_username" id="admin_auth_username" class="form-control" value="admin" readonly />
          </div>
          <div class="form-group">
            <label class="control-label">Password</label>
            <input type="password" name="admin_auth_password" id="admin_auth_password" class="form-control" />
          </div>
          <div class="form-group">
            <button type="button" name="admin_auth_submit" id="admin_auth_submit" class="btn btn-flat bg-blue pull-right"><i class="fa fa-lock"></i> Authenticate</button>
          </div>
          <div class="clearfix" style="clear: both"></div>
        </form>
      </div>
    </div>

  </div>
</div>