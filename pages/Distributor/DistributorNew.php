<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$DistributorRecID	= $_GET['DistributorRecID'];


if($DistributorMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$DistributorCode = $DistributorName = $RegionRecID = $TerritoryRecID = $Active = '';
$valid=0;

$SelectEmpDetailNew	= $pdo->prepare("SELECT d.RecID as DesignationRecID,d.Designation,d.RegionApplicable,d.TerritoryApplicable,
										d.HeadquarterApplicable,r.RegionName,t.TerritoryName,hq.RegionTerritoryHQName,r.RecID AS RegionRecID,
										t.RecID AS TerritoryRecID, hq.RecID AS RegionTerritoryHQRecID,EmployeeName,r.RegionName,e.RecID AS EmployeeRecID
										FROM employee e 
										LEFT JOIN designation d ON d.RecID= e.DesignationRecID
										LEFT JOIN region r ON r.RecID=e.RegionRecID
										LEFT JOIN region_territory t ON t.RecID=e.TerritoryRecID
										LEFT JOIN region_territory_hq hq ON hq.RecID=e.RegionTerritoryHQRecID
										LEFT JOIN user u ON u.EmployeeRecID=e.RecID
										
										WHERE u.RecID=$LoggedInUser");
$SelectEmpDetailNew->execute();
$SelectEmpDetailNewDS		= $SelectEmpDetailNew->fetch();
$DesignationRecID		= $SelectEmpDetailNewDS['DesignationRecID'];
$Designation			= $SelectEmpDetailNewDS['Designation'];
$RegionApplicable		= $SelectEmpDetailNewDS['RegionApplicable'];
$TerritoryApplicable	= $SelectEmpDetailNewDS['TerritoryApplicable'];
$HeadquarterApplicable	= $SelectEmpDetailNewDS['HeadquarterApplicable'];
$TerritoryName			= $SelectEmpDetailNewDS['TerritoryName'];
$RegionTerritoryHQName	= $SelectEmpDetailNewDS['RegionTerritoryHQName'];
$RegionRecID			= $SelectEmpDetailNewDS['RegionRecID'];
$TerritoryRecID			= $SelectEmpDetailNewDS['TerritoryRecID'];
$HeadquarterRecID		= $SelectEmpDetailNewDS['RegionTerritoryHQRecID'];
$EmployeeName			= $SelectEmpDetailNewDS['EmployeeName'];
$EmployeeRecID			= $SelectEmpDetailNewDS['EmployeeRecID'];
$RegionName				= $SelectEmpDetailNewDS['RegionName'];


if($Edit !='')
{
	$SelectTerritory	= $pdo->prepare("SELECT * FROM distributor WHERE RecID=:DistributorRecID");
	$SelectTerritory->bindValue('DistributorRecID',$DistributorRecID);
	$SelectTerritory->execute();
	$SelectTerritoryDS	= $SelectTerritory->fetch();
	$DistributorCode	= $SelectTerritoryDS['DistributorCode'];
	$DistributorName	= $SelectTerritoryDS['DistributorName'];
	$RegionRecID		= $SelectTerritoryDS['RegionRecID'];
	$TerritoryRecID		= $SelectTerritoryDS['TerritoryRecID'];
	$HeadquarterRecID	= $SelectTerritoryDS['HeadquarterRecID'];
	$Active				= $SelectTerritoryDS['Active'];
}

if(isset($_POST['save']))
{
	$DistributorCode 	= trim($_POST['DistributorCode']);
	$DistributorName 	= trim($_POST['DistributorName']);
	
	
	
	if($DistributorRecID!='')
	{
		if(isset($_POST['Active']))
		{
			$Active = 1;
		}
		else
		{
			$Active = 0;
		}
	}

	if($DistributorCode=='')
	{
		$Error = "Enter Code";
		$valid=0;
	}
	else if($DistributorName=='')
	{
		$Error = "Enter Name";
		$valid=0;
	}
	else
	{
		//Check  uniqueness
		if($DistributorRecID=='')
		{
			$UniquenessCheck	= checkDuplicate('distributor','DistributorCode',$DistributorCode,'RecID',-1);
		}
		else
		{
			$UniquenessCheck	= checkDuplicate('distributor','DistributorCode',$DistributorCode,'RecID',$DistributorRecID);
		}		
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "Code already present";
			$valid=0;
		}
		else
		{
			if($DistributorRecID=='')//Insert
			{
				$Active = 1;
				
				$insert_query="INSERT INTO distributor(DistributorCode,DistributorName,Active) 
									VALUES(:DistributorCode,:DistributorName,:Active)";
				
				$iq = $pdo->prepare($insert_query);
				$iq->bindValue('DistributorCode', $DistributorCode);
				$iq->bindValue('DistributorName', $DistributorName);
				$iq->bindValue('Active', $Active);
				$iq->execute();
				$DistributorRecID = $pdo->lastInsertId();
				$Error = '';
			}
			else if($DistributorRecID!='')//Update
			{
				$update_query="UPDATE distributor set DistributorCode=:DistributorCode,DistributorName=:DistributorName,Active=:Active 
									WHERE RecID=:DistributorRecID";
				$uq = $pdo->prepare($update_query);
				$uq->bindValue('DistributorRecID', $DistributorRecID);	
				$uq->bindValue('DistributorCode', $DistributorCode);
				$uq->bindValue('DistributorName', $DistributorName);
				$uq->bindValue('Active', $Active);
				$uq->execute();
				$Error = '';
			}
			
			if(!headers_sent())	
			{
				header("Location:DistributorChild.php?DistributorRecID=$DistributorRecID&Edit=1");
			}
			else
			{
				echo "<script>window.location.href='DistributorChild.php?DistributorRecID=$DistributorRecID&Edit=1';</script>";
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
	<li class="breadcrumb-item"><a href="../Distributor/DistributorView.php">Distributor</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-sitemap"></i><strong class="h5"> Distributor </strong>
				<div class="card-actions">
					<button onClick="window.location='../Distributor/DistributorView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="DistributorNewForm" method="post" action="DistributorNew.php?Edit=<?php echo $Edit;?>&DistributorRecID=<?php echo $DistributorRecID; ?>" enctype="multipart/form-data">
			<input type="hidden" name="RegionApplicable" id="RegionApplicable" value="<?php echo $RegionApplicable ?>" />
			<input type="hidden" name="TerritoryApplicable" id="TerritoryApplicable" value="<?php echo $TerritoryApplicable ?>" />
			<input type="hidden" name="HeadquarterApplicable" id="HeadquarterApplicable" value="<?php echo $HeadquarterApplicable ?>" />
			
			<input type="hidden" name="LoggedINRegionRecID" id="LoggedINRegionRecID" value="<?php echo $RegionRecID; ?>" />
			<input type="hidden" name="LoggedINTerritoryRecID" id="LoggedINTerritoryRecID" value="<?php echo $TerritoryRecID; ?>" />
			<input type="hidden" name="LoggedINHeadquarterRecID" id="LoggedINHeadquarterRecID" value="<?php echo $HeadquarterRecID; ?>" />
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-6">
							<div class="form-group ">
								<label class="form-control-label" for="DistributorCode">Code <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="DistributorCode" name="DistributorCode" placeholder="Code" value="<?php echo $DistributorCode;?>"  onKeyPress="return checkAlphaNumeriWithDash();" required  oninvalid="toastr.error('Enter Code!','',{'closeButton':'true'});"  >
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="DistributorName">Name <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="DistributorName" name="DistributorName" placeholder="Name" value="<?php echo $DistributorName;?>"  onKeyPress="return checkAlphaSpecialChar();" required  oninvalid="toastr.error('Enter Name!','',{'closeButton':'true'});"  >
							</div>
							
							
							
							
							<?php
							if($DistributorRecID!='')
							{
							?>
							<div class="form-group ">
								<label class="form-control-label" for="TerritoryName">Active </label>
								<div class="form-group checkbox checkbox-info checkbox-square">
									<input type="checkbox" name="Active" id="Active" value="<?php echo $Active;?>" <?php if($Active==1){?> checked="checked"<?php }?> /><label class="control-label-sm" for="Active"></label>
								</div>
							</div>
							<?php
							}
							?>
							

							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="save" id="save" value="save" <?php if($Edit==2){?> disabled="disabled" <?php }?> ><i class="fa fa-check" ></i> Next </button>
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
<script type="text/javascript" src="../../js/custom/Distributor.js"></script>
<script>

</script>