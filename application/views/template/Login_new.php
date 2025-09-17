<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head profile="http://gmpg.org/xfn/11">

    <title>Login</title>
    <link rel="stylesheet" href="<?php echo base_url();?>assets/login/style.css" type="text/css" media="all">
    <link rel="stylesheet" href="<?php echo base_url();?>assets/login/normalize.css" type="text/css" media="all">
    <link href='http://fonts.googleapis.com/css?family=Roboto:900,900italic,500,400italic,100,700italic,300,700,500italic,100italic,300italic,400' rel='stylesheet' type='text/css'>
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.min.js"></script>

    <script type="text/javascript">//<![CDATA[

    </script>

</head>
<body style="height: 100%; overflow: hidden; width: 100% !important;">

<div id="fback"><div class="girisback"></div><div class="kayitback">

        <div style="top:40%;left:10%;position:absolute;">

            <img style="width: 500px;" src="<?php echo base_url();?>assets/login/logoMain.png" />

        </div>


    </div></div>

<div id="textbox">
    <div class="toplam">



        <div class="right">
            <div id="ic">
                <h2>Login</h2>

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

                <form action="<?php echo site_url('Welcome/login'); ?>" method="post"id="girisyap" id="sidebar-user-login" class="form-signin">
                    <div class="form-group" >

                        <input type="text" style="font-size:18px;font-weight:300" placeholder="Username" name="username" class="bp-suggestions form-control" cols="50" rows="10" required></input>
                    </div>
                    <div class="form-group soninpt">

                        <input type="password"  style="font-size:18px;font-weight:300" placeholder="Password" name="password" class="bp-suggestions form-control" cols="50" rows="10" required></input>
                    </div>
                    <input type="submit"   value="Login" class="girisbtn" tabindex="100" />
                </form>


            </div>
        </div>

    </div>
</div>
</body>
</html>