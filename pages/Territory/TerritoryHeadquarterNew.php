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

$ARegionTerritoryHQName = '';
$valid=0;

$SelectTerritory	= $pdo->prepare("SELECT RegionName,TerritoryName,RegionRecID 
										FROM region_territory rt
										LEFT JOIN region r ON r.RecID=rt.RegionRecID
										WHERE rt.RecID=:TerritoryRecID");
$SelectTerritory->bindValue('TerritoryRecID',$TerritoryRecID);
$SelectTerritory->execute();
$SelectTerritoryDS	= $SelectTerritory->fetch();
$RegionName			= $SelectTerritoryDS['RegionName'];
$TerritoryName		= $SelectTerritoryDS['TerritoryName'];
$RegionRecID		= $SelectTerritoryDS['RegionRecID'];

if(isset($_POST['AddBtn']))
{
	$ARegionTerritoryHQName = $_POST['RegionTerritoryHQName'];
	
	if($ARegionTerritoryHQName=='')
	{
		$Error = 'Enter Headquarter';
	}
	else
	{
		//Check uniqueness
		$UniquenessCheck	= checkDouubleDuplicate('region_territory_hq','RegionTerritoryRecID','RegionTerritoryHQName',$TerritoryRecID,$ARegionTerritoryHQName,'RecID',-1);
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "Headquarter already present";
			$valid=0;
		}
		else
		{
			$InsertQry = $pdo->prepare("INSERT INTO region_territory_hq(RegionRecID,RegionTerritoryRecID,RegionTerritoryHQName) 
											VALUES(:RegionRecID,:RegionTerritoryRecID,:RegionTerritoryHQName)");
			$InsertQry->bindValue('RegionRecID',$RegionRecID);
			$InsertQry->bindValue('RegionTerritoryRecID',$TerritoryRecID);
			$InsertQry->bindValue('RegionTerritoryHQName',$ARegionTerritoryHQName);
			$InsertQry->execute();
			$ARegionTerritoryHQName = '';
			
			header("Location:TerritoryHeadquarterNew.php?Edit=$Edit&TerritoryRecID=$TerritoryRecID");
		}
	}
}


if(isset($_POST['HQ']))
{
	$HQArr = $_POST['HQ'];
	
	if($HQArr!='')
	{
		foreach($HQArr as $key=>$obj)
		{
			if(isset($obj['DeleteBtn']))
			{
				
				$CheckRefIntegrityValueEmp	= CheckRefIntegrity('employee','RegionTerritoryHQRecID',$key);
				$CheckRefIntegrityValuecus	= CheckRefIntegrity('customer','RegionTerritoryHQRecID',$key);
				$CheckRefIntegrityValuedis	= CheckRefIntegrity('distributor','RegionTerritoryHQRecID',$key);
					
				if($CheckRefIntegrityValueEmp==TRUE && $CheckRefIntegrityValuecus==TRUE && $CheckRefIntegrityValuedis==TRUE)
				{
					$Error = 'Cannot delete this Headquarter';
				}
				else
				{
					$DeleteHQ = $pdo->prepare("DELETE FROM region_territory_hq WHERE RecID=:RecID");
					$DeleteHQ->bindValue('RecID',$key);
					$DeleteHQ->execute();
				}
			}
			else if(isset($obj['SaveBtn'])) 
			{
				$RegionTerritoryHQName = $obj['RegionTerritoryHQName'];
	
				if($RegionTerritoryHQName=='')
				{
					$Error = 'Enter Headquarter';
				}
				else
				{
					//Check uniqueness
					$UniquenessCheck= checkDouubleDuplicate('region_territory_hq','RegionTerritoryRecID','RegionTerritoryHQName',$TerritoryRecID,$RegionTerritoryHQName,'RecID',$key);
					
					if($UniquenessCheck==TRUE)
					{
						$Error = "Headquarter already present";
						$valid=0;
					}
					else
					{
						$UpdateQry = $pdo->prepare("UPDATE region_territory_hq SET RegionTerritoryHQName=:RegionTerritoryHQName
														WHERE RecID=:RecID");
						$UpdateQry->bindValue('RecID',$key);
						$UpdateQry->bindValue('RegionTerritoryHQName',$RegionTerritoryHQName);
						$UpdateQry->execute();

						header("Location:TerritoryHeadquarterNew.php?Edit=$Edit&TerritoryRecID=$TerritoryRecID");
					}
				}
			}
		}
	}
}

//Count Total child records
$SelectTotalHQQry = $pdo->prepare("SELECT * FROM region_territory_hq WHERE RegionTerritoryRecID=:RegionTerritoryRecID");
$SelectTotalHQQry->bindValue('RegionTerritoryRecID',$TerritoryRecID);
$SelectTotalHQQry->execute();
$TotalHQ = $SelectTotalHQQry->rowCount();


include('../../common/navigationbar.php');
?>

<script type="text/javascript">



</script>

<Body style="min-width:500px;">
<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item"><a href="../Territory/TerritoryView.php">Territory / Headquarter</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="icon-location-pin text-primary"></i><strong class="h5"> Territory / Headquarter </strong>
				<div class="card-actions">
					<button onClick="window.location='../Territory/TerritoryView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="TerritoryNewForm" method="post" action="TerritoryHeadquarterNew.php?Edit=<?php echo $Edit;?>&TerritoryRecID=<?php echo $TerritoryRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					<br/>
			<div class="col-md-12" style="padding-left:2%;">
		
		
<div class="row" >
	<div class="col-sm-2">
		<div class="callout callout-info">
			<small class="text-muted">Region</small>
			<br>
			<strong class="h5"><?php echo $RegionName;?></strong>
			<div class="chart-wrapper">
				<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
			</div>
		</div>
	</div>
	<div class="col-sm-2" >
		<div class="callout callout-success">
			<small class="text-muted">Territory</small>
			<br>
			<strong class="h5"><?php echo $TerritoryName;?></strong>
			<div class="chart-wrapper">
			
			</div>
		</div>

							    
</div>
			<br/>
				
				<div>&nbsp;</div>	
				
				<div style="text-align:center; width:100%">
				<table align="center" class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" style="width:50%" >
				<thead>
					<tr>
						<th width="10%" id="Viewth" style="text-align:center">Sr.No.</th>
						<th width="50%" id="Viewth" style="text-align:left">Headquarter</th>
						<th width="15%" id="Viewth" style="text-align:center">Action</th>
					</tr>
				</thead>
				
				<tbody>
					<tr>
						<td id="Viewtd" style="text-align:center">New >></td>
						<td id="Viewtd" style="text-align:center">
						<input type="text" class="form-control form-control-sm" name="RegionTerritoryHQName" id="RegionTerritoryHQName" value="<?php echo $ARegionTerritoryHQName;?>" placeholder="Headquarter" autocomplete="off" <?php if($Edit==2){?> disabled="disabled" <?php }?> onKeyPress="return checkAlphaNumeric(event);">
						</td>
						<td id="Viewtd" style="text-align:center">
						<button type="button" <?php if($Edit==2){?> class="btn btn-sm btn-secondary" <?php }else{?>class="btn btn-sm btn-success"<?php }?> name="AddBtn" id="AddBtn" onClick="return HQCheckValidation('');" title="ADD" <?php if($Edit==2){?> disabled="disabled" <?php }?>><i class="fa fa-plus"></i>&nbsp;ADD</button>
						</td>
					</tr>
					
					<?php
					$i 		= 0;
					$SrNo 	= 1;
					$SelectHeadquarterQry = $pdo->prepare("SELECT * 
																FROM region_territory_hq 
																WHERE RegionTerritoryRecID=:RegionTerritoryRecID
																ORDER BY RegionTerritoryHQName");
					$SelectHeadquarterQry->bindValue('RegionTerritoryRecID',$TerritoryRecID);
					$SelectHeadquarterQry->execute();
					$SelectHeadquarterQryDS = $SelectHeadquarterQry->fetchAll();
					foreach($SelectHeadquarterQryDS as $row)
					{
					$HQRecID				= $row['RecID'];
					$RegionTerritoryHQName 	= $row['RegionTerritoryHQName'];
					
					//Check if this HQ is added in customer or employee
					$CheckInCustomer = $pdo->prepare("SELECT * FROM customer WHERE RegionTerritoryHQRecID=:RegionTerritoryHQRecID");
					$CheckInCustomer->bindValue('RegionTerritoryHQRecID',$HQRecID);
					$CheckInCustomer->execute();
					$CustCount = $CheckInCustomer->rowCount();
					
					$CheckInEmployee = $pdo->prepare("SELECT * FROM employee WHERE RegionTerritoryHQRecID=:RegionTerritoryHQRecID");
					$CheckInEmployee->bindValue('RegionTerritoryHQRecID',$HQRecID);
					$CheckInEmployee->execute();
					$EmpCount = $CheckInEmployee->rowCount();
					
					?>
					<tr <?php if($Edit!=2){?> onDblClick="EditHQChild(<?php echo $i;?>);" <?php } ?>>
						<td id="Viewtd" style="text-align:center"><?php echo $SrNo;?></td>
						<td id="Viewtd" style="text-align:left">
						<label id="<?php echo "HQLabel".$i;?>" style="font-weight:400;"><?php echo $RegionTerritoryHQName;?></label>
						<input type="text" class="form-control form-control-sm" name="HQ[<?php echo $HQRecID;?>][RegionTerritoryHQName]" id="<?php echo 'RegionTerritoryHQName'.$i;?>" value="<?php echo $RegionTerritoryHQName;?>" placeholder="Headquarter" autocomplete="off" onKeyPress="return checkAlphaNumeric(event);" style="text-align:left;display:none;">
						</td>
						<td id="Viewtd" style="text-align:center">
							<!--Edit and Delete-->
							<button type="button" <?php if($Edit==2){?> class="btn btn-sm btn-outline-secondary" <?php }else{?> class="btn btn-outline-primary btn-sm" <?php }?> name="HQ[<?php echo $HQRecID;?>][EditBtn]" id="<?php echo 'EditBtn'.$i;?>" onClick="EditHQChild(<?php echo $i;?>);" title="Modify" style="display:inline;" <?php if($Edit==2){?> disabled="disabled" <?php }?>><i class="fa fa-pencil"></i>
							</button>
							
							<button type="button" <?php if($Edit==2 || $CustCount>0 || $EmpCount>0){?> class="btn btn-sm btn-outline-secondary" <?php }else{?> class="btn btn-outline-danger btn-sm" <?php }?> name="HQ[<?php echo $HQRecID;?>][DeleteBtn]" id="<?php echo 'DeleteBtn'.$i;?>" onClick="return deletechkHQ(<?php echo $i;?>);" title="Delete" style="display:inline;" <?php if($Edit==2 || $CustCount>0 || $EmpCount>0){ ?> disabled="disabled" <?php }?>><i class="fa fa-trash"></i>
							</button>
							
							
							
							<!--Save and Cancel Save-->
							<button type="button" class="btn btn-sm btn-success" name="HQ[<?php echo $HQRecID;?>][SaveBtn]" id="<?php echo 'SaveBtn'.$i;?>" style="display:none" title="Save" onClick="return HQCheckValidation(<?php echo $i;?>);"><i class="fa fa-check"></i>
							</button>
							
							<button type="button" class="btn btn-sm btn-danger" name="HQ[<?php echo $HQRecID;?>][NotSaveBtn]" id="<?php echo 'NotSaveBtn'.$i;?>" style="display:none" title="Cancel" onClick="cancelfunction(<?php echo $i;?>);"><i class="fa fa-remove"></i>
							</button>
						</td>
					</tr>
					<?php
					$i++;
					$SrNo++;
					}
					?>
				</tbody>
				</table>
				
				</div>	
				
						
				<div align="center">			
					<div>&nbsp;</div>	
					
					<div class="form-group">
						<button type="button" class="btn btn-secondary" name="back" id="back" value="back" onClick="location.href='TerritoryNew.php?TerritoryRecID=<?php echo $TerritoryRecID;?>&Edit=<?php echo $Edit;?>'"> Back</button>
						&nbsp;&nbsp;
						<button type="button" class="btn btn-primary" name="save" id="save" value="save" <?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="checkTotalHQ(<?php echo $TotalHQ;?>)" ><i class="fa fa-check" ></i> Save
						</button>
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

