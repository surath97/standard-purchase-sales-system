<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Deshika Flowers</title>
  <link rel="icon" href="<?php echo base_url();?>assets/mislogo.png">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link href="<?php echo base_url('assets/bootstrap/css/bootstrap.min.css'); ?>" rel="stylesheet" type="text/css" />
  <link href="<?php echo base_url('assets/bootstrap/css/daterangepicker.css'); ?>" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
  <link href="<?php echo base_url('assets/plugins/ionicons-2.0.1/css/ionicons.min.css'); ?>" rel="stylesheet" type="text/css" />
  <link href="<?php echo base_url('assets/css/AdminLTE.min.css'); ?>" rel="stylesheet" type="text/css" />
  <link href="<?php echo base_url('assets/css/AdminLTE.css'); ?>" rel="stylesheet" type="text/css" />
  <link href="<?php echo base_url('assets/plugins/datatables/dataTables.bootstrap.css'); ?>" rel="stylesheet" type="text/css" />
  <link href="<?php echo base_url('assets/css/animate.min.css'); ?>" rel="stylesheet" type="text/css" /> <!-- animation -->
  <link href="<?php echo base_url('assets/plugins/jvectormap/jquery-jvectormap-1.2.2.css'); ?>" rel="stylesheet" type="text/css" />
  <link href="<?php echo base_url('assets/css/skins/_all-skins.min.css'); ?>" rel="stylesheet" type="text/css" />
  <link href="<?php echo base_url('assets/css/nprogress.css'); ?>" rel="stylesheet" type="text/css" />
  <link rel="stylesheet" href="<?php echo base_url(''); ?>assets/plugins/datepicker/datepicker3.css">
  <script src="<?php echo base_url('assets/plugins/jQuery/jQuery-2.1.4.min.js'); ?>" type="text/javascript"></script>
  <script src="<?php echo base_url('assets/js/jquery.multicolselect.js'); ?>" type="text/javascript"></script>
  <link href="<?php echo base_url('assets/css/select2.min.css'); ?>" rel="stylesheet" type="text/css" />
  <script src="<?php echo base_url('assets/js/select2.min.js?a=1'); ?>" type="text/javascript"></script>
  <!-- <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/select2/3.5.1/select2.css"> -->
  <!-- <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/select2/3.5.1/select2-bootstrap.csss"> -->
  <!-- <script src="http://ivaynberg.github.io/select2/js/jquery-1.7.1.min.js"></script> -->
  <!-- <script src="//cdnjs.cloudflare.com/ajax/libs/select2/3.5.1/select2.js"></script> -->
  <link rel="stylesheet" href="<?php echo base_url('assets/plugins/iCheck/all.css');?>" />
  <script src="<?php echo base_url(''); ?>assets/js/jquery-quickedit.js" type="text/javascript"></script>
  <script src="<?php echo base_url('assets/plugins/datatables/jquery.dataTables.min.css'); ?>" type="text/css"></script>

  <style>
        
  
  #clock {
    width: 100px;
    height: 100px;
    margin: 10px auto 60px auto;
    position: relative;
    top: 0px;
    left: 0px;
  }
  .rotatingHands {
    position: absolute;
    width: 250px;
    height: 100px;
    top: 0px;
    left: 00px;
  }

  #hours, #minutes, #seconds {
    position: absolute;
    display: block;
  }

  .glass {
    position: absolute;
    width: 100px;
    height: 100px;
    top: 0px;
    left: 0px;
  }

  .list-create-btn{
    background-color: #00a65a;
    border-color: #008d4c;
    font-size:14px !important;
    color:#FFF !important;
    border-radius: 5px !important;
    margin-left: 2px !important;
  }

  .update-btn{
    background-color:#605ca8 !important;
    font-size:14px !important;
    color:#FFF !important;
  }

  .delete-btn{
    background-color: #dd4b39;
    border-color: #d73925;
    color:#FFF !important;
    font-size:14px !important;
  }

  .reset-btn{
    background-color: #f39c12;
    border-color: #e08e0b;
    color:#FFF !important;
    font-size:14px !important;
  }

  .savenew-btn{
    background-color: #00c0ef;
    border-color: #00acd6;
    color:#FFF !important;
    font-size:14px !important;
  }

  .saveclose-btn{
    background-color: #00a65a;
    border-color: #008d4c;
    color:#FFF !important;
    font-size:14px !important;
   
  }



  .print-form-btn{
    background-color:#f4f4f4 !important;
    font-size:14px !important;
    color:#444 !important;
    border-color:#ddd !important;
  }


  .update-form-btn{
    background-color:#605ca8 !important;
    font-size:14px !important;
    color:#FFF !important;
  }

  .delete-form-btn{
    background-color: #dd4b39;
    border-color: #d73925;
    color:#FFF !important;
    font-size:14px !important;
  }

  .reset-form-btn{
    background-color: #f39c12;
    border-color: #e08e0b;
    color:#FFF !important;
    font-size:14px !important;
  }

  .savenew-form-btn{
    background-color: #00c0ef;
    border-color: #00acd6;
    color:#FFF !important;
    font-size:14px !important;
  }

  .saveclose-form-btn{
    background-color: #00a65a;
    border-color: #008d4c;
    color:#FFF !important;
    font-size:14px !important;
  }

  .inactive-btn{
    background-color: #5c5c60 !important;
    border-color: #5c5c60;
    color:#FFF !important;
    font-size:14px !important;
  }

  .active-btn{
    background-color: #5c5c60 !important;
    border-color: #5c5c60;
    color:#FFF !important;
    font-size:14px !important;
  }

  .export-btn{
    background-color: #933b70 !important;
    border-color: #933b70;
    color:#FFF !important;
    font-size:14px !important;
  }

  .pdf-btn{
    background-color: #6c1c5c !important;
    border-color: #6c1c5c;
    color:#FFF !important;
    font-size:14px !important;
  }

  .excel-btn{
    background-color: #3a6c55 !important;
    border-color: #3a6c55;
    color:#FFF !important;
    font-size:14px !important;
  }

  .new-btn:hover{
    /* color:#FFF !important; */
    opacity:0.9;
    cursor:pointer;
  }

  .table-responsive-new{
    table-layout:fixed !important;
  }
  .overflow-auto{
    overflow:auto !important;
  }
  .table-responsive-new tbody tr td{
    word-wrap:break-word;
  }

  .custom-hr{
    margin:0px 0px 10px 0px;
  }
  
  .padd-bottom-10{
    padding-bottom:10px;
  }
  
  .margin-bottom-0{
    margin-bottom:0px;
  }
  /*ljhij*/
  /*            .table-fixed thead {
  width: 97%;
  }
  .table-fixed tbody {
  height: 230px;
  overflow-y: auto;
  width: 100%;
  }
  .table-fixed thead, .table-fixed tbody, .table-fixed tr, .table-fixed td, .table-fixed th {
  display: block;
  }
  .table-fixed tbody td, .table-fixed thead > tr> th {
  float: left;
  border-bottom-width: 0;
  }*/

  .overline {
    text-decoration:overline;
    border-bottom: 1px solid #000;
  }
  .underline {
    /*                border-bottom: 1px dotted black;
    padding-bottom: 2px;*/

    /*text-decoration:underline;*/
    border-bottom: 4px ridge #000;

    /*border-bottom-style: ridge;*/
    .nowrap{
      white-space: nowrap;
    }
  }

  /*just to test*/

  /*.sidebar-menu li a:hover, .sidebar-menu li.active{*/
  .sidebar-menu li a:hover, .sidebar-menu li a.selected{
    background-color: #96C11F;
    color: #fff;
    -moz-transition: background-color 0.01s;
    -webkit-transition: background-color 0.01s;
    -o-transition: background-color 0.01s;
    transition: background-color 0.01s;
  }
  li a{
    /*                display: block;
    color: #969E8D;
    width: 196px;
    padding: 3px 4px;
    margin: 5px 13px;
    border-bottom: 1px dotted #96BF1F;*/


    -moz-transition: background-color .3s ease-in;
    -webkit-transition: background-color .3s ease-in;
    -o-transition: background-color .3s ease-in;
    transition: background-color .3s ease-in;
  }

  /*Checkboxes styles*/
  .checkb input[type="checkbox"] { display: none; }

  .checkb input[type="checkbox"] + label {
    display: block;
    position: relative;
    padding-left: 35px;
    margin-bottom: 20px;
    font: 14px/20px 'Open Sans', Arial, sans-serif;
    color: #ddd;
    cursor: pointer;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
  }

  .checkb input[type="checkbox"] + label:last-child { margin-bottom: 0; }

  .checkb input[type="checkbox"] + label:before {
    content: '';
    display: block;
    width: 20px;
    height: 20px;
    border: 1px solid #6cc0e5;
    position: absolute;
    left: 0;
    top: 0;
    opacity: .6;
    -webkit-transition: all .12s, border-color .08s;
    transition: all .12s, border-color .08s;
  }

  .checkb input[type="checkbox"]:checked + label:before {
    width: 10px;
    top: -5px;
    left: 5px;
    border-radius: 0;
    opacity: 1;
    border-top-color: transparent;
    border-left-color: transparent;
    -webkit-transform: rotate(45deg);
    transform: rotate(45deg);
  }

  #tables_report thead tr th{
    position:sticky !important;
    top:0;
  }

  .sticky-tbl-header {
    display: table;
      width: 100%;
      position: absolute;
  }

  .sticky-table {
    max-width: 100%;
    max-height: 80vh;
    overflow: auto;
    border-top: 1px solid #ddd;
    border-bottom: 1px solid #ddd;
    padding: 0!important
  }

  .sticky-table table {
    margin-bottom: 0;
    width: 100%;
    max-width: 100%;
    border-spacing: 0
  }

  .sticky-table table tr.sticky-row td, .sticky-table table tr.sticky-row th {
    background-color: #fafafa;
    border-top: 0;
    position: relative;
    outline: #ddd solid 1px;
    z-index: 5
  }

  .sticky-table table td.sticky-cell, .sticky-table table th.sticky-cell {
    background-color: #fafafa;
    outline: #ddd solid 1px;
    position: relative;
    z-index: 10
  }

  .sticky-table table tr.sticky-row td.sticky-cell, .sticky-table table tr.sticky-row th.sticky-cell { z-index: 15 }
  </style>




</head>

<body class="skin-blue sidebar-mini">

  <!-- Site wrapper -->
  <style>

    .noPadd{
      padding-right: 0px;
      padding-left: 0px;
    }

    .cursor-pointer{
        cursor:pointer;
    }

    table thead tr th{
      background-color: #3c8dbc !important;
      color: #fff;
    }
    .heading-h1{
      margin: 0;font-size: 24px;
    }
    .control-label:not(.col-sm-1):not(.col-sm-2):not(.col-sm-3):not(.col-sm-4):not(.col-sm-5):not(.col-sm-6):not(.col-sm-7):not(.col-sm-8):not(.col-md-1):not(.col-md-2):not(.col-md-3):not(.col-md-4):not(.col-md-5):not(.col-md-6):not(.col-md-7):not(.col-md-8){
        width: 100% !important;
        
        
    }
    .box-header {
      clear: both;
    }
    .red-border{
      border:1px solid red;
    }
    .bg-danger{
      padding: 10px;
    }
    .form-error{
      border: 1px solid #ff8787 !important;
      box-shadow: 0 0 1px 0 #ff8787;
      animation-name: error-amimation;
      animation-duration: 0.5s;
    }
    .form-error:active{
      border: 1px solid #ff8787 !important;
    }
    .form-error:focus{
      border: 1px solid #ff8787 !important;
    }

    .form-error-out{
      animation-name: error-amimation-out;
      animation-duration: 0.5s;
    }
    @keyframes error-amimation {
      0% {box-shadow: 0 0 0px 0px red;}
      25% {box-shadow: 0 0 3px 0px red;}
      50% {box-shadow: 0 0 0px 0px red;}
      75% {box-shadow: 0 0 3px 0px red;}
      100% {box-shadow: 0 0 0px 0px red;}
    }

    @keyframes error-amimation-out {
      0% {box-shadow: 0 0 0px 0px red;}
      25% {box-shadow: 0 0 3px 0px red;}
      50% {box-shadow: 0 0 0px 0px red;}
      75% {box-shadow: 0 0 3px 0px red;}
      100% {box-shadow: 0 0 0px 0px red;}
    }

    .header-no-top-padding{
      padding-top: 0px;
    }
    .header-new-parent{
      margin: 10px 0px 10px 4px;
    }
    .header-new-child h1{
      font-size: 24px;
      margin:0px;
    }
    .clearfixnew{
      clear: both;
      margin: 10px;
    }
    .create-list-box{
      padding: 10px 0px 10px 0px;
    }
    .header-new-child label{
      margin-left:10px;
    }
    .header-new-child a{
      margin-left:10px;
    }
    .pdf-header-2 td{
      font-size:14px !important;
    } 
    
    .pdf-header-1 td{
      font-size:14px !important;
    
    } 
    /* chamath */
    .btn-border{
      border-radius: 5px !important;
      margin-left: 2px !important;
      font-size:14px !important;

    }

    .span{
      margin-right:22px !important;
    }
    .main{
      margin-left: -30px !important;
      width:100%;
    }
    .width{
      width:50px !important;
    }

  </style>

  <?php
  //print_r($this->companyInfo);
  $this->companyInfo['address'] = htmlspecialchars(trim(preg_replace('/\s\s+/', ' ', $this->companyInfo['address'])));
  $this->companyInfo['comName'] = htmlspecialchars(trim(preg_replace('/\s\s+/', ' ', $this->companyInfo['comName'])));
  $this->companyInfo['phone'] = htmlspecialchars(trim(preg_replace('/\s\s+/', ' ', $this->companyInfo['phone'])));
  $this->companyInfo['email'] = htmlspecialchars(trim(preg_replace('/\s\s+/', ' ', $this->companyInfo['email'])));
  $this->companyInfo['fax'] = htmlspecialchars(trim(preg_replace('/\s\s+/', ' ', $this->companyInfo['fax'])));
  $this->companyInfo['web'] = htmlspecialchars(trim(preg_replace('/\s\s+/', ' ', $this->companyInfo['web'])));

  ?>
  <?php
  $b64image = base64_encode(file_get_contents(base_url('assets/img/logo/'.(!empty($this->companyInfo['logo']) ?$this->companyInfo['logo']: 'mislogo.jpg').'?nocache='.sha1($_SESSION['time']))));
  ?>
  <script>
    var comInfo    =   {
      "companyName":"<?php echo $this->companyInfo['comName'];?>",
      "mobile":"<?php echo $this->companyInfo['phone'];?>",
      "email":"<?php echo $this->companyInfo['email'];?>",
      "fax":"<?php echo $this->companyInfo['fax'];?>",
      "web":"<?php echo $this->companyInfo['web'];?>",
      "address":"<?php echo ($this->companyInfo['address']);?>"
    };

    var b64image    =   "<?php echo $b64image;?>";

    var base_url_new    =   "<?php echo base_url();?>";

  </script>


  <div class="wrapper">

    <header class="main-header">
      <!-- Logo -->
      <?php //date_default_timezone_set("Asia/Colombo");?>
      <a href="<?php echo base_url('welcome'); ?>" class="logo">
        <!-- mini logo for sidebar mini 50x50 pixels -->
        <span class="logo-mini"><b>ERP LANKA</b></span>
        <!-- logo for regular state and mobile devices -->
        <span class="logo-lg" style="font-size:12px;font-weight:750;"><b>PURCHASING & SALES</b></span>
      </a>
      <!-- Header Navbar: style can be found in header.less -->
      <nav class="navbar navbar-static-top" role="navigation">
        <!-- Sidebar toggle button-->
        <a href="#" class="sidebar-toggle" data-layout="sidebar-collapse" role="button"> <!-- data-toggle="offcanvas" -->
          <span class="sr-only">Toggle navigation</span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </a>

        <div class="navbar-custom-menu">
  
          <ul class="nav navbar-nav">

            <?php
              $result=$this->db->query("SELECT comName FROM company");
              $result=$result->result();
              if(isset($result[0])){
                $comName=$result[0]->comName;
              }else{
                $comName="";
              }
            ?>

            <li class="dropdown notifications-menu">
              <a href="<?php echo base_url();?>" class="dropdown-toggle noti fadein" >
                <i class="fa fa-home"></i>
              </a>
            </li>

            <li class="dropdown user user-menu">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <span class="hidden-xs"><?php echo $comName; ?></span>
              </a>

              <ul class="dropdown-menu progress-bar-striped active" style="background-color: #00c0ef;  padding:7px;">

                <div id="clock" class="info" >
                  <div class="rotatingHands"><img id="hours" src="<?php echo base_url('assets/img/hours.png'); ?>" style="width: 150px;" /></div>
                  <div class="rotatingHands"><img id="minutes" src="<?php echo base_url('assets/img/minutes.png'); ?>" style="width: 150px;" /></div>
                  <div class="rotatingHands"><img id="seconds" src="<?php echo base_url('assets/img/seconds.png'); ?>" style="width: 150px;"/></div>
                  <div class="glass"><img src="<?php echo base_url('assets/img/glass.png'); ?>" style="width: 150px;"/></div>
                  <img src="<?php echo base_url('assets/img/clock.png'); ?>" style="width: 150px;" />
                </div>

                <li class="user-footer">
                  <div class="pull-left">
                    <button style="margin: 0px 1px;border-radius: 3px;" type="button" onclick="pwModel();" value="changePw" id="changePw" name="changePw" class="btn btn-info pull-right btn-flat progress-bar-striped">  Change Password</button>
                  </div>
                  <div class="pull-right">
                    <a href="<?php echo site_url('Welcome/logout'); ?>" class="btn btn-info bg-olive- progress-bar-striped " style="background-color: #00c0ef;" ><i class="fa fa-sign-out fa-fw fa-2x-"></i>
                    Sign out</a>
                  </div>
                </li>

              </ul>
            </li>
              <!-- Control Sidebar Toggle Button -->
            <li>
              <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
            </li>
          </ul>
        </div>
      </nav>
    </header>
      <!--<div id="processBar" class="col-sm-12"></div>-->
      <div class="modal fade" data-backdrop="static"  id="model_alertReconcil">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header" style="background-color: #F7CF07">
              <button type="button" class="close" data-dismiss="modal" hidden="" aria-hidden="false">×</button>
              <h4 class="modal-title">Warning!</h4>
            </div>
            <div class="modal-body ">
              <center>   <p>You have previous Reconciliation in process, Do you want to continue?</p></center>
            </div>
            <div class="modal-footer">
              <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
              <button type="button" class="btn btn-primary" onclick="previousReconcilUserClick_Yes()">Yes</button>
              <button type="button" class="btn btn-danger" onclick="previousReconcilUserClick_No()">No</button>
            </div>
          </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
      </div><!-- /.modal -->
      <!--<div id="main" class="col-sm-12"></div>-->
<style>
    .date-picker{
      text-align: right !important;
    }

   
</style>
<script>
   function pwModel(){
    $('#changePwModel').modal('show');
} 

function savePwPopup(btnType) {
                    var username = "<?php echo $_SESSION['session_user_data']['userName']?>";// this is txtSite textbox value. 
                    var prepassword1 = document.getElementById("prepassword1").value;// this is txtSite textbox value. 
                    var password1 = document.getElementById("password1").value;//  
                    var cpassword1 = document.getElementById("cpassword1").value;// . 
                    var logoutUrl = "<?php echo site_url('Welcome/logout'); ?>";
                    
                        $.ajax({
                            url: "<?php echo base_url("Setup_user_control/savePwPopup"); ?>",
                            type: 'POST',
                            data: {
                                "username": username,
                                "prepassword1": prepassword1,
                                "password1": password1,
                                "cpassword1": cpassword1,
                            },
                            success: function (data) {
                                if (data == 'notexist') {
                                    document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg">Previous Password Not Mached!</span>';
                                    document.getElementById('lblsiteDetails').style.color = "Red";
                                    $(".errorMsg").fadeOut(3000);

                                }else if(data == 'notexist'){
                                    document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg"> Password Not Mached!</span>';
                                    document.getElementById('lblsiteDetails').style.color = "Red";
                                    $(".errorMsg").fadeOut(3000);
                                }
                                else {
                                    if (data == 'TRUE') {
                                        document.getElementById('lblsiteDetails').innerHTML = '<span class="errorMsg">Password Updated Successfully!</span>';
                                        document.getElementById('lblsiteDetails').style.color = "Green";
                                        $(".errorMsg").fadeOut(7000);
                                        document.getElementById("pwModal_form").reset();
                                        if (btnType === 'save&Close') {
                                            setTimeout(function(){ $('#changePwModel').modal('hide'); }, 1000);
                                          
                                        }
                                        window.location = logoutUrl;
                                        //                                    var a = document.getElementById("lblErr");
                                        //                                    a.innerHTML = "This Account Name Allready Exist";
                                    } else {

                                    }

                                }
                                return;
                            }
                        });
                    
                }
  </script>



<form id="pwModal_form" class="form-horizontal">
            <div class="modal fade changePwModel " tabindex="-1" data-backdrop="static" data-keyboard="false"
                 id="changePwModel" role="dialog">
                <div class="modal-dialog">

                    <!-- Modal content-->
                    <div class="modal-content center ">

                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                            <h4 class="modal-title">Change Password</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="modSite" class="col-sm-3 control-label">Previous Password &nbsp;</label>
                                <div class="col-sm-8">
                                    <input type="password"  class="form-control" name="prepassword1" id="prepassword1"
                                           placeholder="Previous Password">
                                    <span id="errorMsg"></span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="telophone" class="col-sm-3 control-label">New Password &nbsp;

                                </label>
                                <div class="col-sm-8">
                                    <input type="password" class="form-control" name="password1" id="password1"
                                           placeholder="New Password">

                                </div>
                            </div>

                            <div class="form-group">
                                <label for="telophone" class="col-sm-3 control-label">Confirm Password &nbsp;

                                </label>
                                <div class="col-sm-8">
                                    <input type="password" class="form-control" name="cpassword1" id="cpassword1"
                                           placeholder="Confirm Password">

                                </div>
                            </div>
                            <div class="form-group">
                                <label for="k" id="f" class="col-sm-3 control-label">&nbsp;</label>
                                <div class="col-sm-8 ">
                                    <label for="lblsiteDetails" id="lblsiteDetails" class="col-sm- control-label">
                                        &nbsp;</label>
                                </div>
                            </div>

                        </div>

                        <div class="flex-columns">
                            <div class=" modal-footer">
                                <!--<div class="navbar-header">-->
                                <div class="col-sm-11">
                                    <button type="button" id="btnSavesite" class="btn btn-success "
                                            onclick="savePwPopup('save&Close')"><i class="fa fa-arrow-circle-up"></i>
                                        Save & Close
                                    </button>
                                    <!--                                </div>-->
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </form>