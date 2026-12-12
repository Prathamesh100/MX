<?php
include 'common/global.php';

$Error	= '';

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
	$Username	= trim($_POST['Username']);
	$Password	= trim($_POST['Password']);
	
	if($user->login($Username,$Password))
	{
		$user->redirect('pages/Common/home.php');
	}
	else
	{
		$Error = "Invalid login details";
	}
}
else
{
	if ($user->is_loggedin())
	$user->redirect('pages/Common/home.php');
}
?>


<!--
 * GenesisUI - Bootstrap 4 Admin Template
 * @version v1.8.4
 * @link https://genesisui.com
 * Copyright (c) 2017 creativeLabs Łukasz Holeczek
 * @license Commercial
 -->
<!DOCTYPE html>
<html lang="en">

<head><meta http-equiv="Content-Type" content="text/html; charset=shift_jis">

    
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Clever Bootstrap 4 Admin Template">
    <meta name="author" content="Lukasz Holeczek">
    <meta name="keyword" content="Clever Bootstrap 4 Admin Template">
    <link rel="shortcut icon" href="img/fav.png">

    <title>Onscore</title>

    <!-- Icons -->
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/simple-line-icons.css" rel="stylesheet">

    <!-- Main styles for this application -->
    <link href="css/style.css" rel="stylesheet">

</head>
<script type="text/javascript">
function LoginPageValidation()
{
	var Username	= document.getElementById('Username');
	var Password	= document.getElementById('Password');
	
	if(Username.value.trim()!='')
	{
		if(Password.value.trim()!='')
		{
			return true;
		}
		else
		{
			toastr.error("Enter Password!");
			Password.focus();
			return false;
		}
	}
	else
	{
		toastr.error("Enter Username!");
		Username.focus();
		return false;
	}
}
</script>

<body class="app flex-row align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6"  style="background:#FFFFFF">
			
				<?php if($Error!=''){?><br><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="col-md-6" align="center">
				<br>
				<!--<img src="img/logo/ofologoi.png"  onClick="return false"/>-->
				</div >
                <div >
				
                    <div >
					
                        <div class="card-block" align="center">
						
						<div class="col-md-12" align="left">
						<form name="LoginPage" id="LoginPage" action="index.php" method="post" enctype="multipart/form-data">
                            <h4>Login</h4>
                            <p class="text-muted"></p>
                            <div class="input-group mb-4">
                                <span class="input-group-addon"><i class="icon-user"></i>
                                </span>
                                <input type="text" class="form-control" placeholder="Username" name="Username" id="Username" autofocus>
                            </div>
                            <div class="input-group mb-4">
                                <span class="input-group-addon"><i class="icon-lock"></i>
                                </span>
                                <input type="password" class="form-control" placeholder="Password" name="Password" id="Password">
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <button type="submit" class="btn btn-primary px-4" name="LoginBtn" id="LoginBtn" onClick="return LoginPageValidation();">Login</button>
                                </div>
                                <div class="col-6 text-right">
                                    <!--<button type="button" class="btn btn-link px-0">Forgot password?</button>-->
                                </div>
                            </div>
							</form>
							</div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap and necessary plugins -->
    <script src="js/libs/jquery.min.js"></script>
    <script src="js/libs/tether.min.js"></script>
    <script src="js/libs/bootstrap.min.js"></script>
	
	<!-- Plugins and scripts required by this views -->
    <script src="js/libs/toastr.min.js"></script>


    <!-- Custom scripts required by this view -->
    <script src="js/views/notifications.js"></script>



</body>

</html>