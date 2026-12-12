<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$EmployeeRecID		= $_GET['EmployeeRecID'];

if($EmployeeMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$EmpUsername = $NewPassword = $ConfirmPassword = '';
$CurrentDate = date('Y-m-d');
$valid=0;


if($Edit !='')
{
	$SelectEmployee	= $pdo->prepare("SELECT Username FROM employee e 
										WHERE e.RecID=:EmployeeRecID");
	$SelectEmployee->bindValue('EmployeeRecID',$EmployeeRecID);
	$SelectEmployee->execute();
	$SelectEmployeeDS		= $SelectEmployee->fetch();
	$EmpUsername			= $SelectEmployeeDS['Username'];
}

if(isset($_POST['save']))
{
	$EmpUsername		= trim($_POST['Username']);
	$NewPassword 		= trim($_POST['NewPassword']);
	$ConfirmPassword 	= trim($_POST['ConfirmPassword']);
	
	if($NewPassword=='')
	{
		$Error = "Enter New Password";
		$valid = 0;
	}
	else if($ConfirmPassword=='')
	{
		$Error = "Enter Confirm Password";
		$valid = 0;
	}
	else if($NewPassword!=$ConfirmPassword)
	{
		$Error = "Passwords does not match";
		$valid = 0;
	}
	else
	{	
		$Password = $NewPassword;	
		//1. employee table (Main DB) -----------------------------------------------------------------------------------------------------------------------------
		$Empupdate_query = "UPDATE employee SET Password=:Password WHERE RecID=:RecID";
		$empuq = $pdo->prepare($Empupdate_query);
		$empuq->bindValue('RecID', $EmployeeRecID);
		$empuq->bindValue('Password', $Password);
		$empuq->execute();
			
		//2. user (Main DB) --------------------------------------------------------------------------------------------------------------------------------------
		$EmpUserupdate_query = "UPDATE user SET Password=:Password WHERE EmployeeRecID=:EmployeeRecID";
		$empuuq = $pdo->prepare($EmpUserupdate_query);
		$empuuq->bindValue('Password', $Password);
		$empuuq->bindValue('EmployeeRecID', $EmployeeRecID);
		$empuuq->execute();

		
		
		
		$Error = '';
		
		
		if(!headers_sent())	
		{
			header("Location:EmployeeNew.php?EmployeeRecID=$EmployeeRecID&Edit=$Edit");
		}
		else
		{
			echo "<script>window.location.href='EmployeeNew.php?EmployeeRecID=$EmployeeRecID&Edit=$Edit';</script>";
		}
	}	
}


if(isset($_POST['Back']))
{
			if(!headers_sent())	
			{
				header("Location:EmployeeNew.php?EmployeeRecID=$EmployeeRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='EmployeeNew.php?EmployeeRecID=$EmployeeRecID&Edit=$Edit';</script>";
			}
}

include('../../common/navigationbar.php');
?>

<script type="text/javascript">



</script>

<Body style="min-width:500px;">
<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item"><a href="../Employee/EmployeeView.php">Employee</a>
	</li>
	<li class="breadcrumb-item active">Reset Password</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="icon-user"></i><strong class="h5">Employee </strong>
				<div class="card-actions">
					<button onClick="window.location='../Employee/EmployeeView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="EmployeeNewForm" method="post" action="EmployeeChangePassword.php?Edit=<?php echo $Edit;?>&EmployeeRecID=<?php echo $EmployeeRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
			
				<div class="row">
					
						<div class="col-md-6">
							<div class="form-group ">
								<label class="form-control-label" for="Username">Username </label>
								<input type="text" class="form-control" id="Username" name="Username" placeholder="Username" value="<?php echo $EmpUsername;?>" readonly=""  >
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="NewPassword">New Password <font style="color:#FF0000">*</font></label>
								<input type="password" class="form-control" id="NewPassword" name="NewPassword" placeholder="New Password" value="<?php echo $NewPassword;?>"  onKeyPress="return checkAlphaNumeric();" tabindex="2" >
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="ConfirmPassword">Confirm Password <font style="color:#FF0000">*</font></label>
								<input type="password" class="form-control" id="ConfirmPassword" name="ConfirmPassword" placeholder="Confirm Password" value="<?php echo $ConfirmPassword;?>"  onKeyPress="return checkAlphaNumeric();" tabindex="2" >
							</div>
							
							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-default" name="Back" id="Back" value="Back" >Back
								</button>
								&nbsp;
								<button type="submit" class="btn btn-primary" name="save" id="save" value="save" onclick="return ChangePasswordValidation();" <?php if($Edit==2){?> disabled="disabled" <?php }?>  ><i class="fa fa-check" ></i> Save
								</button>
							</div>
							

						</div>
						

				</div>
			</div>
			</form>
		</div>
	</div>
</div>
<?php 
include('../../common/footer.php');
?>
<script type="text/javascript" src="../../js/custom/Employee.js"></script>
<script>

</script>