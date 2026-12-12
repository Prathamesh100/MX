<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$EmployeeRecID		= $_GET['EmployeeRecID'];

$Array1[]='';
$Array2[]='';


if($EmployeeMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$EmployeeCode = $EmployeeName = $EmpUsername = $Password = $PhoneNo = $EmailID = $DateOfJoining = $RegionRecID = $TerritoryRecID = $RegionTerritoryHQRecID = $DesignationRecID = $TargetPOB = $TargetConversion = $Active = $UserRoleRecID = $LastAccessDateTime='';
$CurrentDate = date('Y-m-d');
$valid=0;

$RegionApplicable = $TerritoryApplicable = $HeadquarterApplicable = 0;


if($Edit !='')
{
	$SelectEmployee	= $pdo->prepare("SELECT EmployeeCode,EmployeeName,e.Username,e.Password,PhoneNo,EmailID,DateOfJoining,RegionRecID,TerritoryRecID,
										RegionTerritoryHQRecID,DesignationRecID,TargetPOB,TargetConversion,Active,
										RegionApplicable,TerritoryApplicable,HeadquarterApplicable,UserRoleRecID,U.LastAccessDateTime
										FROM employee e 
										LEFT JOIN designation d ON d.RecID=e.DesignationRecID
										LEFT JOIN user U ON U.EmployeeRecID=e.RecID
										WHERE e.RecID=:EmployeeRecID");
	$SelectEmployee->bindValue('EmployeeRecID',$EmployeeRecID);
	$SelectEmployee->execute();
	$SelectEmployeeDS		= $SelectEmployee->fetch();
	$EmployeeCode			= $SelectEmployeeDS['EmployeeCode'];
	$OldEmployeeCode		= $SelectEmployeeDS['EmployeeCode'];
	$EmployeeName			= $SelectEmployeeDS['EmployeeName'];
	$EmpUsername			= $SelectEmployeeDS['Username'];
	$Password				= $SelectEmployeeDS['Password'];
	$OldPassword			= $SelectEmployeeDS['Password'];
	$PhoneNo 				= $SelectEmployeeDS['PhoneNo'];
	$EmailID 				= $SelectEmployeeDS['EmailID'];
	$DateOfJoining 			= $SelectEmployeeDS['DateOfJoining'];
	$RegionRecID			= $SelectEmployeeDS['RegionRecID'];
	$TerritoryRecID			= $SelectEmployeeDS['TerritoryRecID'];
	$RegionTerritoryHQRecID = $SelectEmployeeDS['RegionTerritoryHQRecID'];
	$DesignationRecID 		= $SelectEmployeeDS['DesignationRecID'];
	//$TargetPOB 				= $SelectEmployeeDS['TargetPOB'];
	//$TargetConversion		= $SelectEmployeeDS['TargetConversion'];
	$Active					= $SelectEmployeeDS['Active'];
	$OldActive				= $SelectEmployeeDS['Active'];
	$RegionApplicable		= $SelectEmployeeDS['RegionApplicable'];
	$TerritoryApplicable	= $SelectEmployeeDS['TerritoryApplicable'];
	$HeadquarterApplicable	= $SelectEmployeeDS['HeadquarterApplicable'];
	$UserRoleRecID			= $SelectEmployeeDS['UserRoleRecID'];
	$LastAccessDateTime		= $SelectEmployeeDS['LastAccessDateTime'];
	
	if($LastAccessDateTime!='0000-00-00 00:00:00')
	{
	$date_array    = explode(" ",$LastAccessDateTime); 
	$Date   = $date_array[0]; // year  seqment
 	$Time  = $date_array[1];
	
	$LastAccessDateTime1=convertdateto($Date);
	
  	$LastAccessDateTime      =$LastAccessDateTime1.' '.$Time;
  	}
	else
	{
	$LastAccessDateTime='';
	}
	/*$SelectEmpUserRoleChild = $pdo->prepare("SELECT * FROM employee_user_role WHERE EmployeeRecID=:EmployeeRecID");
	$SelectEmpUserRoleChild->bindValue('EmployeeRecID',$EmployeeRecID);
	$SelectEmpUserRoleChild->execute();
	$SelectEmpUserRoleChildDS 	= $SelectEmpUserRoleChild->fetch();
	$UserRoleRecID 				= $SelectEmpUserRoleChildDS['UserRoleRecID'];*/
}

if(isset($_POST['save']))
{
	$EmployeeCode 			= trim($_POST['EmployeeCode']);
	$EmployeeName 			= trim($_POST['EmployeeName']);
	$EmpUsername			= trim($_POST['Username']);
	$PhoneNo 				= trim($_POST['PhoneNo']);
	$EmailID 				= trim($_POST['EmailID']);
	$DateOfJoining 			= trim($_POST['DateOfJoining']);
	$RegionRecID			= trim($_POST['RegionRecID']);
	$TerritoryRecID			= trim($_POST['TerritoryRecID']);
	$RegionTerritoryHQRecID = trim($_POST['RegionTerritoryHQRecID']);
	$DesignationRecID 		= trim($_POST['DesignationRecID']);
	$UserRoleRecID			= trim($_POST['UserRoleRecID']);
	
	$RegionApplicable		= trim($_POST['RegionApplicable']);
	$TerritoryApplicable	= trim($_POST['TerritoryApplicable']);
	$HeadquarterApplicable	= trim($_POST['HeadquarterApplicable']);
	
	if($Edit=='')
	{
		$Password 			= trim($_POST['Password']);
	}
	
	$PhoneNoLength 			= strlen($PhoneNo);
	$ZeroString 			= '';
	$ZeroString 			= str_pad($ZeroString,$PhoneNoLength,'0',STR_PAD_LEFT);
	
	$NameLength 			= strlen($EmployeeName);
	$DotString 				= '';
	$DotString 				= str_pad($DotString,$NameLength,'.',STR_PAD_LEFT);
	
	$regexEmail ="/^[-a-z0-9~!$%^&*_=+}{\'?]+(\.[-a-z0-9~!$%^&*_=+}{\'?]+)*@([a-z0-9_][-a-z0-9_]*(\.[-a-z0-9_]+)*\.(aero|arpa|biz|com|coop|edu|gov|in|info|int|mil|museum|name|net|org|pro|travel|mobi|[a-z][a-z])|([0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}))(:[0-9]{1,5})?$/i";
	
	
	if($EmployeeCode=='')
	{
		$Error = "Enter Code";
		$valid = 0;
	}
	else if($EmployeeName=='' || ($EmployeeName==$DotString))
	{
		$Error = "Enter Name";
		$valid = 0;
	}
	else if(($PhoneNo=='') || (!is_numeric($PhoneNo)) || (strlen($PhoneNo)<7) || (strlen($PhoneNo)>15) || ($PhoneNo==$ZeroString))
	{
		$Error = "Enter valid Phone No.";
		$valid = 0;
	}
	else if(($EmailID=='') || (!preg_match($regexEmail,$EmailID)))
	{
		$Error = "Enter valid Email ID";
		$valid = 0;
	}
	else if($DateOfJoining=='')
	{
		$Error = "Enter valid Date of Joining";
		$valid = 0;
	}
	else if($DesignationRecID=='')
	{
		$Error = "Select Designation";
		$valid = 0;
	}
	else if($RegionApplicable==1 && $RegionRecID=='')
	{
		$Error = "Select Region";
		$valid = 0;
	}
	else if($TerritoryApplicable==1 && $TerritoryRecID=='')
	{
		$Error = "Select Territory";
		$valid = 0;
	}
	else if($HeadquarterApplicable==1 && $RegionTerritoryHQRecID=='')
	{
		$Error = "Select Headquarter";
		$valid = 0;
	}
	
	else if($EmpUsername=='')
	{
		$Error = "Enter Username";
		$valid = 0;
	}
	else if($Edit=='' && $Password=='')
	{
		$Error = "Enter Password";
		$valid = 0;
	}
	else if($UserRoleRecID=='')
	{
		$Error = "Select User Role";
		$valid = 0;
	}
	else
	{
		//Uniqueness check for Username
		$UniquenessCheckCode 		= FALSE;
		$UniquenessCheckUsername 	= FALSE;
		
		if($EmployeeRecID=='')
		{
			$UniquenessCheckCode	= checkDuplicate('employee','EmployeeCode',$EmployeeCode,'RecID',-1);
			$UniquenessCheckUsername	= checkDuplicate('employee','Username',$EmpUsername,'RecID',-1);
			
		/*	//Check Uniqueness of username in common DB
			$pdo1 		= Database1::connect();
			$commondb 	= Database::$dbName;
			$CheckUniquenessInCommDB = $pdo1->prepare("SELECT COUNT(*) AS UsernameCount FROM employee WHERE AppUsername=:AppUsername AND DbName=:commondb");
			$CheckUniquenessInCommDB->bindValue('AppUsername',$EmpUsername);
			$CheckUniquenessInCommDB->bindValue('commondb',$commondb);
			$CheckUniquenessInCommDB->execute();
			$CheckUniquenessInCommDBDS 	= $CheckUniquenessInCommDB->fetch();
			$UsernameCount 				= $CheckUniquenessInCommDBDS['UsernameCount'];
			
			if($UsernameCount>0)
			{
				$UniquenessCheckUsername = TRUE;
			}*/
		}
		else if($EmployeeRecID!='')//Edit
		{
			$UniquenessCheckCode	= checkDuplicate('employee','EmployeeCode',$EmployeeCode,'RecID',$EmployeeRecID);
		}
		
		if($UniquenessCheckCode==TRUE)
		{
			$Error = "Code already exists";
			$valid=0;
		}
		else if($UniquenessCheckUsername==TRUE)
		{
			$Error = "Username already exists";
			$valid=0;
		}
		else
		{
			
			if($EmployeeRecID=='')//Insert
			{
				$Active = 1;
				
				//1. employee table (Main DB) -----------------------------------------------------------------------------------------------------------------------------
				$Empinsert_query = "INSERT INTO employee(EmployeeCode,EmployeeName,Username,Password,PhoneNo,EmailID,DateOfJoining,RegionRecID,TerritoryRecID,
										RegionTerritoryHQRecID,DesignationRecID,Active,UserRoleRecID)
										VALUES(:EmployeeCode,:EmployeeName,:Username,:Password,:PhoneNo,:EmailID,:DateOfJoining,:RegionRecID,:TerritoryRecID,
										:RegionTerritoryHQRecID,:DesignationRecID,:Active,:UserRoleRecID)";
				$empiq = $pdo->prepare($Empinsert_query);
				$empiq->bindValue('EmployeeCode', $EmployeeCode);
				$empiq->bindValue('EmployeeName', $EmployeeName);
				$empiq->bindValue('Username', $EmpUsername);
				$empiq->bindValue('Password', $Password);
				$empiq->bindValue('PhoneNo', $PhoneNo);
				$empiq->bindValue('EmailID', $EmailID);
				$empiq->bindValue('DateOfJoining', $DateOfJoining);
				$empiq->bindValue('RegionRecID', $RegionRecID);
				$empiq->bindValue('TerritoryRecID', $TerritoryRecID);
				$empiq->bindValue('RegionTerritoryHQRecID', $RegionTerritoryHQRecID);
				$empiq->bindValue('DesignationRecID', $DesignationRecID);
				$empiq->bindValue('Active', $Active);
				$empiq->bindValue('UserRoleRecID', $UserRoleRecID);
				$empiq->execute();
				
				$EmployeeRecID = $pdo->lastInsertId();
				
				//2. user (Main DB) --------------------------------------------------------------------------------------------------------------------------------------
				$EmpUserinsert_query = "INSERT INTO user(Username,Password,UsernameAlias,EmployeeRecID) 
											VALUES(:Username,:Password,:UsernameAlias,:EmployeeRecID)";
				$empuiq = $pdo->prepare($EmpUserinsert_query);
				$empuiq->bindValue('Username', $EmpUsername);
				$empuiq->bindValue('Password', $Password);
				$empuiq->bindValue('UsernameAlias', $EmployeeName);
				$empuiq->bindValue('EmployeeRecID', $EmployeeRecID);
				$empuiq->execute();
				
				$EmpUserRecID = $pdo->lastInsertId();
				
			
				$Error = '';
			}
			else if($EmployeeRecID!='')//Update
			{				
				if(isset($_POST['Active']))
				{
					$Active = 1;
				}
				else
				{
					$Active = 0;
				}
				
				if($Active==0)
				{
					$Password = 'DEACTIVATED';
				}
				
				if(($OldActive==0 && $Active==1) && ($Password=='DEACTIVATED'))
				{
					$Password = $EmpUsername;
				}
				
				//1. employee table (Main DB) -----------------------------------------------------------------------------------------------------------------------------
				$Empupdate_query = "UPDATE employee SET EmployeeCode=:EmployeeCode,EmployeeName=:EmployeeName,Password=:Password,PhoneNo=:PhoneNo,EmailID=:EmailID,
										DateOfJoining=:DateOfJoining,RegionRecID=:RegionRecID,TerritoryRecID=:TerritoryRecID,RegionTerritoryHQRecID=:RegionTerritoryHQRecID,
										DesignationRecID=:DesignationRecID,Active=:Active,UserRoleRecID=:UserRoleRecID
										WHERE RecID=:RecID";
				$empuq = $pdo->prepare($Empupdate_query);
				$empuq->bindValue('RecID', $EmployeeRecID);
				$empuq->bindValue('EmployeeCode', $EmployeeCode);
				$empuq->bindValue('EmployeeName', $EmployeeName);
				$empuq->bindValue('Password', $Password);
				$empuq->bindValue('PhoneNo', $PhoneNo);
				$empuq->bindValue('EmailID', $EmailID);
				$empuq->bindValue('DateOfJoining', $DateOfJoining);
				$empuq->bindValue('RegionRecID', $RegionRecID);
				$empuq->bindValue('TerritoryRecID', $TerritoryRecID);
				$empuq->bindValue('RegionTerritoryHQRecID', $RegionTerritoryHQRecID);
				$empuq->bindValue('DesignationRecID', $DesignationRecID);
				$empuq->bindValue('Active', $Active);
				$empuq->bindValue('UserRoleRecID', $UserRoleRecID);
				$empuq->execute();
				
				//2. user (Main DB) --------------------------------------------------------------------------------------------------------------------------------------
				$EmpUserupdate_query = "UPDATE user SET Password=:Password,UsernameAlias=:UsernameAlias
											WHERE EmployeeRecID=:EmployeeRecID";
				$empuuq = $pdo->prepare($EmpUserupdate_query);
				$empuuq->bindValue('Password', $Password);
				$empuuq->bindValue('UsernameAlias', $EmployeeName);
				$empuuq->bindValue('EmployeeRecID', $EmployeeRecID);
				$empuuq->execute();
				
				
				
				$Error = '';
			}
			
			if(!headers_sent())	
			{
				header("Location:EmployeeView.php");
			}
			else
			{
				echo "<script>window.location.href='EmployeeView.php';</script>";
			}
		}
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
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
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
			
			
			<form id="EmployeeNewForm" method="post" action="EmployeeNew.php?Edit=<?php echo $Edit;?>&EmployeeRecID=<?php echo $EmployeeRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
			<input type="hidden" name="RegionApplicable" id="RegionApplicable" value="<?php echo $RegionApplicable;?>">
			<input type="hidden" name="TerritoryApplicable" id="TerritoryApplicable" value="<?php echo $TerritoryApplicable;?>">
			<input type="hidden" name="HeadquarterApplicable" id="HeadquarterApplicable" value="<?php echo $HeadquarterApplicable;?>">
				<div class="row">
					
						<div class="col-md-6">
							<div class="form-group ">
								<label class="form-control-label" for="EmployeeCode">Code <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="EmployeeCode" name="EmployeeCode" placeholder="Code" value="<?php echo $EmployeeCode;?>"  onKeyPress="return checkAlphaNumeric();" required  oninvalid="toastr.error('Enter Code!','',{'closeButton':'true'});"  >
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="EmployeeName">Name <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="EmployeeName" name="EmployeeName" placeholder="Name" value="<?php echo $EmployeeName;?>"  onKeyPress="return onlyAlphabetwithDot();" required  oninvalid="toastr.error('Enter Name!','',{'closeButton':'true'});"  >
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="PhoneNo">Phone No. <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="PhoneNo" name="PhoneNo" placeholder="Phone No." value="<?php echo $PhoneNo;?>"  onKeyPress="return onlyNumbers();" required  oninvalid="toastr.error('Enter Phone No.!','',{'closeButton':'true'});"  >
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="EmailID">Email ID <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="EmailID" name="EmailID" placeholder="Email ID" value="<?php echo $EmailID;?>"   required  oninvalid="toastr.error('Enter Email ID!','',{'closeButton':'true'});"   > <!--onKeyPress="return NoSpecialCharValidation();"-->
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="DateOfJoining">Date Of Joining <font style="color:#FF0000">*</font></label>
								<input type="date" class="form-control" id="DateOfJoining" name="DateOfJoining" placeholder="Date Of Joining" value="<?php echo $DateOfJoining;?>"  required  oninvalid="toastr.error('Enter Date Of Joining!','',{'closeButton':'true'});" max="<?php echo $CurrentDate;?>" >
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="DesignationRecID">Designation <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="DesignationRecID" id="DesignationRecID" required oninvalid="toastr.error('Select Designation!','',{'closeButton':'true'});">
								<option value="">SELECT</option>
								<?php
								$SelectDesignationQry = $pdo->prepare("SELECT * FROM designation ORDER BY Designation");
								$SelectDesignationQry->execute();
								$SelectDesignationQryDS = $SelectDesignationQry->fetchAll();
								foreach($SelectDesignationQryDS as $rrow)
								{
									$DRecID			= $rrow['RecID'];
									$DDesignation	= $rrow['Designation'];
								?>
								<option value="<?php echo $DRecID;?>" <?php if($DRecID==$DesignationRecID){?> selected="selected"<?php }?>><?php echo $DDesignation;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group" id="RegionDiv" <?php if($RegionApplicable==0){?> style="display:none"<?php }?>>
								<label class="form-control-label" for="RegionRecID">Region <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="RegionRecID" id="RegionRecID" oninvalid="toastr.error('Select Region!','',{'closeButton':'true'});"  oninput="RegionChange(getValueById('RegionRecID',''),'1','1');">
								<option value="">SELECT</option>
								<?php
								$SelectRegionQry = $pdo->prepare("SELECT * FROM region ORDER BY RegionName");
								$SelectRegionQry->execute();
								$SelectRegionQryDS = $SelectRegionQry->fetchAll();
								foreach($SelectRegionQryDS as $rrow)
								{
									$RRecID			= $rrow['RecID'];
									$RRegionName	= $rrow['RegionName'];
								?>
								<option value="<?php echo $RRecID;?>" <?php if($RRecID==$RegionRecID){?> selected="selected"<?php }?>><?php echo $RRegionName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group" id="TerritoryDiv" <?php if($TerritoryApplicable==0){?> style="display:none"<?php }?>>
								<label class="form-control-label" for="TerritoryRecID">Territory <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="TerritoryRecID" id="TerritoryRecID" oninvalid="toastr.error('Select Territory!','',{'closeButton':'true'});" oninput="TerritoryChange(getValueById('RegionRecID',''),getValueById('TerritoryRecID',''),'1','1');">
								<option value="">SELECT</option>
								<?php
								$SelectTerritoryQry = $pdo->prepare("SELECT * FROM region_territory WHERE RegionRecID=:RegionRecID ORDER BY TerritoryName");
								$SelectTerritoryQry->bindValue('RegionRecID',$RegionRecID);
								$SelectTerritoryQry->execute();
								$SelectTerritoryQryDS = $SelectTerritoryQry->fetchAll();
								foreach($SelectTerritoryQryDS as $rrow)
								{
									$TRecID			= $rrow['RecID'];
									$TTerritoryName	= $rrow['TerritoryName'];
								?>
								<option value="<?php echo $TRecID;?>" <?php if($TRecID==$TerritoryRecID){?> selected="selected"<?php }?>><?php echo $TTerritoryName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group" id="HeadquarterDiv" <?php if($HeadquarterApplicable==0){?> style="display:none"<?php }?>>
								<label class="form-control-label" for="RegionTerritoryHQRecID">Headquarter <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="RegionTerritoryHQRecID" id="RegionTerritoryHQRecID" oninvalid="toastr.error('Select Headquarter!','',{'closeButton':'true'});" >
								<option value="">SELECT</option>
								<?php
								$SelectHQQry = $pdo->prepare("SELECT * FROM region_territory_hq 
																WHERE RegionRecID=:RegionRecID AND RegionTerritoryRecID=:RegionTerritoryRecID
																ORDER BY RegionTerritoryHQName");
								$SelectHQQry->bindValue('RegionRecID',$RegionRecID);
								$SelectHQQry->bindValue('RegionTerritoryRecID',$TerritoryRecID);
								$SelectHQQry->execute();
								$SelectHQQryDS = $SelectHQQry->fetchAll();
								foreach($SelectHQQryDS as $rrow)
								{
									$HRecID					= $rrow['RecID'];
									$HRegionTerritoryHQName	= $rrow['RegionTerritoryHQName'];
								?>
								<option value="<?php echo $HRecID;?>" <?php if($HRecID==$RegionTerritoryHQRecID){?> selected="selected"<?php }?>><?php echo $HRegionTerritoryHQName;?></option>
								<?php
								}
								?>
								</select>
							</div>
	

						</div>
						
						
						<div class="col-md-6">
							<div class="form-group">
								<label class="form-control-label" for="Username">Username <?php if($EmployeeRecID==''){?><font style="color:#FF0000">*</font><?php } ?></label>
								<input type="text" class="form-control" id="Username" name="Username" placeholder="Username" value="<?php echo $EmpUsername;?>" onKeyPress="return checkAlphaNumeric();" required  oninvalid="toastr.error('Enter valid Username!','',{'closeButton':'true'});" <?php if($EmployeeRecID!=''){?> readonly=""<?php }?>  >
							</div>
							
							<?php
							if($EmployeeRecID=='')
							{
							?>
							<div class="form-group">
								<label class="form-control-label" for="Password">Password <font style="color:#FF0000">*</font></label>
								<input type="password" class="form-control" id="Password" name="Password" placeholder="Password" value="<?php echo $Password;?>"  onKeyPress="return NoSpecialCharValidation();" required  oninvalid="toastr.error('Enter valid Password!','',{'closeButton':'true'});"  >
							</div>
							<?php
							}
							?>
							
							<div class="form-group ">
								<label class="form-control-label" for="UserRoleRecID">User Role <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="UserRoleRecID" id="UserRoleRecID" required oninvalid="toastr.error('Select User Role!','',{'closeButton':'true'});" >
								<option value="">SELECT</option>
								<?php
								$SelectUserRoleQry = $pdo->prepare("SELECT * FROM user_role ORDER BY UserRole");
								$SelectUserRoleQry->execute();
								$SelectUserRoleQryDS = $SelectUserRoleQry->fetchAll();
								foreach($SelectUserRoleQryDS as $rrow)
								{
									$URRecID	= $rrow['RecID'];
									$URUserRole	= $rrow['UserRole'];
								?>
								<option value="<?php echo $URRecID;?>" <?php if($URRecID==$UserRoleRecID){?> selected="selected"<?php }?>><?php echo $URUserRole;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group ">
								<div id="UserRoleDiv" name="UserRoleDiv">
								</div>
							</div>
							
							
							
							<?php
							if($EmployeeRecID!='')
							{
							?>
							<div class="form-group ">
								<label class="form-control-label" for="ActiveC">Active </label>
								<div class="form-group checkbox checkbox-info checkbox-square">
									<input type="checkbox" name="Active" id="Active" value="<?php echo $Active;?>" <?php if($Active==1){?> checked="checked"<?php }?> /><label class="control-label-sm" for="Active"></label>
								</div>
							</div>
							
							
							<div class="form-group ">
								<label class="form-control-label" for="ActiveC">Last Access Date Time</label>
								
							<input type="text" class="form-control" name="LastAccessDateTime" id="LastAccessDateTime"
							 readonly="readonly" value="<?php echo $LastAccessDateTime;?>" />
								
							</div>
							<?php
							}
							?>
							
							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="save" id="save" value="save" <?php if($Edit==2){?> disabled="disabled" <?php }?> ><i class="fa fa-check" ></i> Save
								</button>
								&nbsp;&nbsp;&nbsp;
								
								<?php
								if($EmployeeRecID!='')
								{
								?>
								<button type="button" class="btn btn-primary" name="resetpasswordbtn" id="resetpasswordbtn" value="Reset Password" <?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="location.href='EmployeeChangePassword.php?EmployeeRecID=<?php echo $EmployeeRecID;?>&Edit=<?php echo $Edit;?>'" > Reset Password
								</button>
								<?php
								}
								?>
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