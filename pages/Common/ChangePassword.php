<?php
include '../../common/global.php';

$pdo = Database::connect();

$Error = '';
$Edit				= $_GET['Edit'];
$UserManagerRecID	= $_GET['UserManagerRecID'];

$username = $newpassword = $oldpassword=$confirmpassword = '';


$Active=0;
$userphoto='';



if($Edit !='')
{
	$SelectUserManagerQry	= $pdo->prepare("SELECT * FROM user WHERE RecID=:UserManagerRecID");
	$SelectUserManagerQry->bindValue('UserManagerRecID',$UserManagerRecID);
	$SelectUserManagerQry->execute();
	$SelectUserManagerQryDS	= $SelectUserManagerQry->fetch();
	$username		= $SelectUserManagerQryDS['Username'];
	$password		= $SelectUserManagerQryDS['Password'];
	$UserNameAlias	= $SelectUserManagerQryDS['UsernameAlias'];
	$EmployeeRecID	= $SelectUserManagerQryDS['EmployeeRecID'];
}

if(isset($_POST['save']))
{
	$oldpassword 		= trim($_POST['oldpassword']);
	$newpassword 		= trim($_POST['newpassword']);
	$confirmpassword 	= trim($_POST['confirmpassword']);
	
	
	if ($oldpassword == '')
	{
		$Error="Enter Old Password";
	}
	else if ($oldpassword != $password)
	{
		$Error="Incorrect Old Password";
	}
	else if($newpassword=='')
	{
		$Error = "Enter New Password";
	}
	else if($confirmpassword=='')
	{
		$Error = "Enter Confirm Password";
	}
	else if (($newpassword != $confirmpassword) && ($Edit!=''))
	{
		$Error="Passwords does not match";
	}
	else
	{
		$UserUpdateRecord	= $pdo->prepare("UPDATE user SET Password=:newpassword WHERE RecID=:UserManagerRecID");
		$UserUpdateRecord->bindValue('newpassword',$newpassword);
		$UserUpdateRecord->bindValue('UserManagerRecID',$UserManagerRecID);
		$UserUpdateRecord->execute();
		
		
		$EmpUpdateRecord	= $pdo->prepare("UPDATE employee SET Password=:newpassword WHERE RecID=:EmployeeRecID");
		$EmpUpdateRecord->bindValue('newpassword',$newpassword);
		$EmpUpdateRecord->bindValue('EmployeeRecID',$EmployeeRecID);
		$EmpUpdateRecord->execute();
		
		$pdo1 = Database1::connect();
		$commondb=Database::$dbName;
		
		/*$Update_query2="UPDATE employee SET AppPassword =:newpassword 
							WHERE EmployeeRecID =:EmployeeRecID AND DbName =:commondb";
		$uq2 = $pdo1->prepare($Update_query2);
		$uq2->bindValue('newpassword', $newpassword);				
		$uq2->bindValue('EmployeeRecID', $EmployeeRecID);
		$uq2->bindValue('commondb', $commondb); 
		$uq2->execute();*/
		Database1::disconnect();
		
		header("Location:../Common/home.php");			
	}	
}
include('../../common/navigationbar.php');
?>

<script type="text/javascript">

</script>

<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Account</li>
	<li class="breadcrumb-item active">Change Password</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="icon-lock text-success"></i><strong class="h5"> Change Password </strong>
				<div class="card-actions">
					<button onclick="window.location='../Common/home.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					
					</button>
				</div>
			</div>
			<div class="card-block">
				<div class="row">
					<div class="col-md-6">
					<!-- <h6>Simple Form</h6>-->
						<form id="ChangePasswordForm" method="post" action="ChangePassword.php?Edit=<?php echo $Edit;?>&UserManagerRecID=<?php echo $UserManagerRecID; ?>" enctype="multipart/form-data">
						<input type="hidden" id="OldpasswordCheck" name="OldpasswordCheck" value="<?php echo $password; ?>" />
						
						<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
						<div class="form-group">
							<label class="form-control-label" for="username">Username </label>
							<input type="text" class="form-control" id="username" name="username" placeholder="Username" value="<?php echo $username;?>" 
							required oninvalid="toastr.error('Enter Username.!');"  readonly="readonly"  >
						</div>
						
					
						<div class="form-group">
							<label class="form-control-label" for="oldpassword">Old Password <font style="color:#FF0000">*</font></label>
							<input type="password" class="form-control" id="oldpassword" name="oldpassword" placeholder="Old Password"  
							onKeyPress="return checkAlphaNumeric();"
							value="<?php echo $oldpassword;?>"	required oninvalid="toastr.error('Enter Password.!');" min="6" >
						</div>
					
						
						<div class="form-group">
							<label class="form-control-label" for="newpassword">New Password <font style="color:#FF0000">*</font></label>
							<input type="password" class="form-control" id="newpassword" name="newpassword" placeholder="New Password" 
							onKeyPress="return checkAlphaNumeric();"
							value="<?php echo $newpassword;?>"	required oninvalid="toastr.error('Enter Password.!');" min="6" >
						</div>
						
						
						<div class="form-group">
							<label class="form-control-label" for="confirmpassword">Confirm Password <font style="color:#FF0000">*</font></label>
							<input type="password" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="Confirm Password" 
							onKeyPress="return checkAlphaNumeric();"
							value="<?php echo $confirmpassword;?>"	required oninvalid="toastr.error('Enter valid confirm password.!');" min="6" >
						</div>
						

						<div class="form-group">
							<button type="submit" class="btn btn-primary" name="save" id="save" value="save" onclick="return ChangePasswordValidation();" >
								<i class="fa fa-check"></i> Save
							</button>
						</div>
						
						</form>
					</div>
					
				</div>
			</div>
		</div>
	</div>
</div>
<?php 
include('../../common/footer.php');
?>

<script type="text/javascript" src="../../js/custom/User.js"></script>