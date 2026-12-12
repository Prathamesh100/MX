<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 			= '';
$Edit			= $_GET['Edit'];
$TerritoryRecID	= $_GET['TerritoryRecID'];


if($TerritoryMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$RegionRecID = $TerritoryName = '';
$valid=0;


if($Edit !='')
{
	$SelectTerritory	= $pdo->prepare("SELECT * FROM region_territory WHERE RecID=:TerritoryRecID");
	$SelectTerritory->bindValue('TerritoryRecID',$TerritoryRecID);
	$SelectTerritory->execute();
	$SelectTerritoryDS	= $SelectTerritory->fetch();
	$RegionRecID		= $SelectTerritoryDS['RegionRecID'];
	$TerritoryName		= $SelectTerritoryDS['TerritoryName'];
	$OldRegionRecID = $RegionRecID;
}

if(isset($_POST['next']))
{
	$RegionRecID 	= trim($_POST['RegionRecID']);
	$TerritoryName 	= trim($_POST['TerritoryName']);
	

	if($RegionRecID=='')
	{
		$Error = "Select Region";
		$valid=0;
	}
	else if($TerritoryName=='')
	{
		$Error = "Enter Territory";
		$valid=0;
	}
	else
	{
		//Check  uniqueness
		if($TerritoryRecID=='')
		{
			$UniquenessCheck	= checkDouubleDuplicate('region_territory','RegionRecID','TerritoryName',$RegionRecID,$TerritoryName,'RecID',-1);
		}
		else
		{
			$UniquenessCheck	= checkDouubleDuplicate('region_territory','RegionRecID','TerritoryName',$RegionRecID,$TerritoryName,'RecID',$TerritoryRecID);
		}	
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "Territory already present";
			$valid=0;
		}
		else
		{
			if($TerritoryRecID=='')//Insert
			{
				$insert_query="INSERT INTO region_territory(RegionRecID,TerritoryName) VALUES(:RegionRecID,:TerritoryName)";
				
				$iq = $pdo->prepare($insert_query);
				$iq->bindValue('RegionRecID', $RegionRecID);
				$iq->bindValue('TerritoryName', $TerritoryName);
				$iq->execute();
				$TerritoryRecID = $pdo->lastInsertId();
				$Error = '';
			}
			else if($TerritoryRecID!='')//Update
			{
				if($OldRegionRecID!=$RegionRecID)
				{
					$Regionupdate_query="UPDATE region_territory_hq set RegionRecID=:RegionRecID WHERE RegionTerritoryRecID=:TerritoryRecID";
					$Reguq = $pdo->prepare($Regionupdate_query);
					$Reguq->bindValue('RegionRecID', $RegionRecID);	
					$Reguq->bindValue('TerritoryRecID', $TerritoryRecID);
					$Reguq->execute();
				}
				$update_query="UPDATE region_territory set RegionRecID=:RegionRecID,TerritoryName=:TerritoryName WHERE RecID=:TerritoryRecID";
				$uq = $pdo->prepare($update_query);
				$uq->bindValue('TerritoryRecID', $TerritoryRecID);	
				$uq->bindValue('RegionRecID', $RegionRecID);
				$uq->bindValue('TerritoryName', $TerritoryName);
				$uq->execute();
				$Error = '';
			}
			
			if(!headers_sent())	
			{
			if($Edit==''){$Edit=1;}
				header("Location:TerritoryHeadquarterNew.php?TerritoryRecID=$TerritoryRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='TerritoryHeadquarterNew.php?TerritoryRecID=$TerritoryRecID&Edit=$Edit';</script>";
			}		
		}
	}		
}

include('../../common/navigationbar.php');
?>

<script type="text/javascript">



</script>
<!--<style>
div.show-image {
    position: relative;
    float:left;
  
}
div.show-image:hover img{
    opacity:0.6;
}
div.show-image:hover button {
    display: block;
}
div.show-image button {
    position:absolute;
    display:none;
}

div.show-image button.delete {
    top:0;
    left:75%;
	background-color: Transparent;
}
</style>-->
<Body style="min-width:500px;">
<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item"><a href="../Territory/TerritoryView.php">Territory</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="icon-location-pin text-primary"></i><strong class="h5"> Territory </strong>
				<div class="card-actions">
					<button onClick="window.location='../Territory/TerritoryView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="TerritoryNewForm" method="post" action="TerritoryNew.php?Edit=<?php echo $Edit;?>&TerritoryRecID=<?php echo $TerritoryRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-6">
							<div class="form-group ">
								<label class="form-control-label" for="RegionRecID">Region <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control-sm" name="RegionRecID" id="RegionRecID" required oninvalid="toastr.error('Select Region!','',{'closeButton':'true'});">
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
							
							<div class="form-group ">
								<label class="form-control-label" for="TerritoryName">Territory <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="TerritoryName" name="TerritoryName" placeholder="Territory" value="<?php echo $TerritoryName;?>"  onKeyPress="return checkAlphaNumeric();" required  oninvalid="toastr.error('Enter Territory!','',{'closeButton':'true'});"  >
							</div>
							

							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="next" id="next" value="next" <?php if($Edit==2){?> disabled="disabled" <?php }?> ><i class="fa fa-check" ></i> Next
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