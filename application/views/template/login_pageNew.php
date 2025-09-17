<!DOCTYPE html><html class=''>
<head>
    <title>Login</title>
    <style>

        html,
body {
  min-height: 100%;
  font-family: Oxygen;
  font-weight: 300;
  font-size: 1em;
  color: #fff;
}
body {
  background: #2e3441;
  background-image: -webkit-radial-gradient(top, circle cover, #4e895e, #2e3441 80%);
  background-image: -moz-radial-gradient(top, circle cover, #69caff, #2e3441 80%); /*backgroud clour #69caff*/ 
  background-image: -o-radial-gradient(top, circle cover, #4e7a89, #2e3441 80%);
  background-image: radial-gradient(top, circle cover, #4e7a89, #2e3441 80%);
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}
.signin {
  display: block;
  position: relative;
  width: 250px;
  margin: 25% auto;
  padding: 20px;
  background-color: rgba(0,0,0,0.1);
  -webkit-border-radius: 5px;
  -moz-border-radius: 5px;
  border-radius: 5px;
  -webkit-box-shadow: inset 1px 1px 0 0 rgba(255,255,255,0.2), inset -1px -1px 0 0 rgba(0,0,0,0.2);
  -moz-box-shadow: inset 1px 1px 0 0 rgba(255,255,255,0.2), inset -1px -1px 0 0 rgba(0,0,0,0.2);
  box-shadow: inset 1px 1px 0 0 rgba(255,255,255,0.2), inset -1px -1px 0 0 rgba(0,0,0,0.2);
}
.signin .avatar {
  width: 100px;
  height: 100px;
  margin: 0 auto 35px auto;
  border: 5px solid #fff;
  -webkit-border-radius: 100%;
  -moz-border-radius: 100%;
  border-radius: 100%;
  -webkit-pointer-events: none;
  -moz-pointer-events: none;
  pointer-events: none;
}
.signin .avatar:before {
  content: "\f272";
  text-align: center;
  font-family: Ionicons;
  display: block;
  height: 100%;
  line-height: 100px;
  font-size: 5em;
}
.signin .inputrow {
  position: relative;
}
.signin .inputrow label {
  position: absolute;
  top: 12px;
  left: 10px;
}
.signin .inputrow label:before {
  color: #538a9a;
  opacity: 0.4;
  -webkit-transition: opacity 300ms 0 ease;
  -moz-transition: opacity 300ms 0 ease;
  transition: opacity 300ms 0 ease;
}
.signin input[type="text"],
.signin input[type="password"] {
  padding: 10px 12px 10px 32px;
  display: block;
  width: 100%;
  margin-bottom: 10px;
  border: 1px solid rgba(255,255,255,0.5);
  background-color: #fff;
  color: #333;
  font-size: 1em;
  font-weight: 300;
  outline: none;
  -webkit-border-radius: 5px;
  -moz-border-radius: 5px;
  border-radius: 5px;
  -webkit-transition: border-color 300ms 0 ease;
  -moz-transition: border-color 300ms 0 ease;
  transition: border-color 300ms 0 ease;
  -webkit-box-sizing: border-box;
  -moz-box-sizing: border-box;
  box-sizing: border-box;
}
.signin input[type="text"]:focus + label:before,
.signin input[type="password"]:focus + label:before {
  opacity: 1;
}
.signin input[type="submit"] , .signin input[type="reset"]  {
  -webkit-appearance: none;
  height: 40px;
  padding: 10px 12px;
  margin-bottom: 10px;
  background-color: #538a9a;
  text-transform: uppercase;
  color: #fff;
  border: 0px;
  /* float: right; */
  margin: 0;
  outline: none;
  -webkit-border-radius: 5px;
  -moz-border-radius: 5px;
  border-radius: 5px;
}
.signin input[type="submit"]:hover, .signin input[type="reset"]:hover{
  background-color: #5e98a8;
}
.signin input[type="submit"]:active, .signin input[type="reset"]:active {
  background-color: #4a7b89;
}
input[type="checkbox"] {
  display: none;
}
input[type="checkbox"] + label {
  position: relative;
  padding-left: 36px;
  font-size: 0.6em;
  font-weight: normal;
  line-height: 16px;
  opacity: 0.8;
  text-transform: uppercase;
  -webkit-user-select: none;
  -moz-user-select: none;
  user-select: none;
}
input[type="checkbox"] + label:before,
input[type="checkbox"] + label:after {
  content: "";
  position: absolute;
  display: block;
  height: 16px;
  -webkit-border-radius: 30px;
  -moz-border-radius: 30px;
  border-radius: 30px;
}
input[type="checkbox"] + label:before {
  left: 0;
  top: -2px;
  width: 30px;
  background: rgba(0,0,0,0.3);
  -webkit-box-shadow: inset 1px 1px 1px 1px rgba(0,0,0,0.3);
  -moz-box-shadow: inset 1px 1px 1px 1px rgba(0,0,0,0.3);
  box-shadow: inset 1px 1px 1px 1px rgba(0,0,0,0.3);
}
input[type="checkbox"] + label:after {
  opacity: 0.3;
  background: #fff;
  top: 0px;
  left: 2px;
  height: 12px;
  width: 12px;
  -webkit-transition: all 200ms 0 ease;
  -moz-transition: all 200ms 0 ease;
  transition: all 200ms 0 ease;
}
input[type="checkbox"]:checked + label {
  opacity: 1;
}
input[type="checkbox"]:checked + label:after {
  opacity: 1;
  left: 16px;
}
.cf:before,
.cf:after {
  content: " ";
  display: table;
}
.cf:after {
  clear: both;
}
.cf {
    *zoom: 1;
}
        .error_message{
            font-size:12px;
        }
</style></head><body>

<link href="https://fonts.googleapis.com/css?family=Oxygen:400,300,700" rel="stylesheet" type="text/css"/>
<link href="https://code.ionicframework.com/ionicons/1.4.1/css/ionicons.min.css" rel="stylesheet" type="text/css"/>
<div class="signin cf"  style="width: 300px;">
  <div style="padding: 30px 0px;">
      <img src="<?php echo base_url('assets/deshika_flowers.png');?>" style="width:255px;"/>
  </div>
    <form action="<?php echo site_url('Welcome/login'); ?>" method="post"id="girisyap" id="sidebar-user-login" class="form-signin">
    <div class="inputrow">
      <input type="text" id="name"  name="username" placeholder="Username"/>
      <label class="ion-person" for="name"></label>
    </div>
    <div class="inputrow">
      <input type="password" id="pass"  name="password" placeholder="Password"/>
      <label class="ion-locked" for="pass"></label>
    </div>


        <?php
        if ($this->session->flashdata('message')) {
            if ($this->session->flashdata('message') == 'error') {
                $this->session->set_flashdata('message', '');
                ?>
                <div class="col-md-1"></div>
                <div class="label label-danger col-md-12 error_message" style="background: rgb(255, 255, 255) none repeat scroll 0% 0%; padding: 10px; color: rgb(92, 81, 81);" >
                    Error occurred.
                </div>
                <?php
            }
        }
        ?>

        <?php
        if ($this->session->flashdata('inactive')) {
            if ($this->session->flashdata('inactive') == 'inactive') {
                $this->session->set_flashdata('inactive', '');
                ?>
                <div class="col-md-1"></div>
                <div class="label label-danger col-md-12 error_message" style="background: rgb(255, 255, 255) none repeat scroll 0% 0%; padding: 10px; color: rgb(92, 81, 81);" >
                    Your Account Disabled Please Contact Administration.
                </div>
                <?php
            }
        }
        ?>

        <?php
        if ($this->session->flashdata('message')) {
            if ($this->session->flashdata('message') == 'error') {
                $this->session->set_flashdata('message', '');
                ?>
                <div class="col-md-1"></div>
                <div class="label label-danger col-md-12 error_message" style="background: rgb(255, 255, 255) none repeat scroll 0% 0%; padding: 10px; color: rgb(92, 81, 81);" >
                    Error occurred.
                </div>
                <?php
            }
        }
        ?>
        <?php
        if ($this->session->flashdata('message')) {
            if ($this->session->flashdata('message') == 'invalied_user') {
                $this->session->set_flashdata('message', '');
                ?>
                <div class="col-md-1"></div>
                <div class="label label-danger col-md-12 error_message" style="background: rgb(255, 255, 255) none repeat scroll 0% 0%; padding: 10px; color: rgb(92, 81, 81);">
                    Incorrect Username or Password..
                </div>
                <br>
                <?php
            }

            if ($this->session->flashdata('message') == 'user_already_logged') {
                $this->session->set_flashdata('message', '');
                ?>
                <div class="col-md-1"></div>
                <div class="label label-danger col-md-12 error_message" style="background: rgb(255, 255, 255) none repeat scroll 0% 0%; padding: 10px; color: rgb(92, 81, 81);">
                    Username already logged in please log out from other devices to login.
                </div>
                <br>
                <?php
            }
        }
        ?>
    <input type="submit" value="Login" style="width:38%"/>
    <input type="reset" value="Cancel" style="width:38%" >
        <button type="button" class="btn-custom" onclick="UserDiagnosis_Modal()" style="width:20%" title="User Diagnosis" ><label class="ion-ios7-gear" style="margin:0;scale:1.5;"></label></button>
        
  </form>
</div>
<style>

  .btn-custom{
    webkit-appearance: none;
    height: 40px;
    padding: 10px 12px;
    margin-bottom: 10px;
    background-color: #538a9a;
    text-transform: uppercase;
    color: #fff;
    border: 0px;
    /* float: left; */
    margin: 0;
    margin-right: 0px;
    outline: none;
    -webkit-border-radius: 5px;
    -moz-border-radius: 5px;
    border-radius: 5px;
    /* margin-right: 5px; */
  }
  .btn-custom:hover {
    background-color: #5e98a8;
  }

</style>

<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>


<link href="<?php echo base_url('assets/css/select2.min.css'); ?>" rel="stylesheet" type="text/css" />
<script src="<?php echo base_url('assets/js/select2.min.js?a=1'); ?>" type="text/javascript"></script>

<script>
	function UserDiagnosis_Modal(){
		$("#UserDiagnosis_Modal_").modal("show");
	}

	function UserDiagnosis(){

		var admin_username = $("#admin_username").val();
		var admin_password = $("#admin_password").val();
		var diagnosis_user = $("#diagnosis_user").val();

		$.ajax({
			url: "<?php echo base_url(); ?>Welcome/UserDiagnosis",
			type: 'POST',
			data: {
				admin_username : admin_username,
				admin_password : admin_password,
				diagnosis_user : diagnosis_user
			},
			success: function (data) {

				console.log(data);
				var json_value      =   JSON.parse(data);
				if(json_value == "FILL_ALL_FIELDS"){
					document.getElementById('danger_text').innerHTML = "Fill all feilds to Diagnosis Users.";
					document.getElementById('danger_text_wrapper').style.display = "block";
					document.getElementById('success_text_wrapper').style.display = "none";
				}else if(json_value == "NO_ACCESS"){
					document.getElementById('danger_text').innerHTML = "You have no Access to Diagnosis Users";
					document.getElementById('danger_text_wrapper').style.display = "block";
					document.getElementById('success_text_wrapper').style.display = "none";
				}else if(json_value == "ERROR"){
					document.getElementById('danger_text').innerHTML = "Could not Diagnosis User";
					document.getElementById('danger_text_wrapper').style.display = "block";
					document.getElementById('success_text_wrapper').style.display = "none";
				}else if(json_value == "SUCCESS"){
					document.getElementById('success_text').innerHTML = "Successfully Logged Out the User";
					document.getElementById('danger_text_wrapper').style.display = "none";
					document.getElementById('success_text_wrapper').style.display = "block";
					setTimeout(function() {
						$("#UserDiagnosis_Modal_").modal("hide");
					}, 1000);
					clearModal();
				}else{
					
				}
			},
			complete: function(){
				
			}
		});

	}

	function clearModal(){
		$("#admin_username").val('');
		$("#admin_password").val('');
		$("#diagnosis_user").val('');
	}

  function ClearInputs(){
    $('#name').val('');
    $('#pass').val('');
  }

</script>


 
<div id="UserDiagnosis_Modal_" class="modal fade" role="dialog" >
	<div class="modal-dialog" style="width: 480px !important;">
		<!-- Modal content-->
		<div class="modal-content"> 
			<div class="modal-header " style="background:#4e895e;color:white;" >
				<button type="button" class="close" data-dismiss="modal">&times;</button>
				<h4 class="modal-title">User Diagnosis</h4>
			</div>
			<div class="modal-body row" id="" style="text-align: left;padding-bottom:0;">
				
				<div class="form-group col-sm-12">
					<label for="admin_username" class="col-sm-4">Admin Username</label>
					<div class="col-sm-8" >
						<input type="text" class="form-control " name="admin_username" id="admin_username">
					</div>
				</div>

				<div class="form-group col-sm-12">
					<label for="admin_password" class="col-sm-4">Admin Password</label>
					<div class="col-sm-8" >
						<input type="password" class="form-control " name="admin_password" id="admin_password">
					</div>
				</div>

				<div class="form-group col-sm-12">
					<label for="diagnosis_user" class="col-sm-4">Diagnosis User</label>
					<div class="col-sm-8">
						<select name="diagnosis_user" id="diagnosis_user" class="form-control selectize" required>
							<option></option>
							<?php foreach ($logged_users as $list) { ?>
								<option value="<?php echo $list->userName; ?>"  ><?php echo $list->userName; ?></option>
							<?php } ?>
						</select>
						<?php echo form_error('username'); ?>
					</div>
				</div>

				<div class="form-group col-sm-12" id="danger_text_wrapper" style="display:none;color:red;text-align:center;">
					<label id="danger_text"></label>
				</div>
				<div class="form-group col-sm-12" id="success_text_wrapper" style="display:none;color:green;text-align:center;"> 
					<label id="success_text"></label>
				</div>

			</div>
			<div class="modal-footer" style="border-top:none;padding-top:0;" >
				<button type="button" class="btn btn-success" onclick="UserDiagnosis();">Diagnosis</button>
				<button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
			</div>
		</div>
	</div>
</div>

</body></html>