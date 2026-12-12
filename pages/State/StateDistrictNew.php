<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 			= '';
$Edit			= $_GET['Edit'];
$StateRecID	= $_GET['StateRecID'];


if($StateMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ADistrictName = '';
$valid=0;

$SelectTerritory	= $pdo->prepare("SELECT StateName 
										FROM state rt
										WHERE rt.RecID=:StateRecID");
$SelectTerritory->bindValue('StateRecID',$StateRecID);
$SelectTerritory->execute();
$SelectTerritoryDS	= $SelectTerritory->fetch();
$StateName			= $SelectTerritoryDS['StateName'];


if(isset($_POST['AddBtn']))
{
	$ADistrictName = $_POST['DistrictName'];
	
	if($ADistrictName=='')
	{
		$Error = 'Enter District';
	}
	else
	{
		//Check uniqueness
		$UniquenessCheck	= checkDouubleDuplicate('district','StateRecID','DistrictName',$StateRecID,$ADistrictName,'RecID',-1);
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "District already present";
			$valid=0;
		}
		else
		{
			$InsertQry = $pdo->prepare("INSERT INTO district(StateRecID,DistrictName) 
											VALUES(:StateRecID,:DistrictName)");
			$InsertQry->bindValue('StateRecID',$StateRecID);
			$InsertQry->bindValue('DistrictName',$ADistrictName);
			$InsertQry->execute();
			$ADistrictName = '';
			
			header("Location:StateDistrictNew.php?Edit=$Edit&StateRecID=$StateRecID");
		}
	}
}


if(isset($_POST['District']))
{
	$DistrictArr = $_POST['District'];
	
	if($DistrictArr!='')
	{
		foreach($DistrictArr as $key=>$obj)
		{
			if(isset($obj['DeleteBtn']))
			{
				
				$CheckRefIntegrityValuecus	= CheckRefIntegrity('customer','DistrictRecID',$key);
					
				if($CheckRefIntegrityValuecus==TRUE)
				{
					$Error = 'Cannot delete this District';
				}
				else
				{
					$DeleteHQ = $pdo->prepare("DELETE FROM district WHERE RecID=:RecID");
					$DeleteHQ->bindValue('RecID',$key);
					$DeleteHQ->execute();
				}
			}
			else if(isset($obj['SaveBtn'])) 
			{
				$DistrictName = $obj['DistrictName'];
	
				if($DistrictName=='')
				{
					$Error = 'Enter District';
				}
				else
				{
					//Check uniqueness
					$UniquenessCheck= checkDouubleDuplicate('district','StateRecID','DistrictName',$StateRecID,$DistrictName,'RecID',$key);
					
					if($UniquenessCheck==TRUE)
					{
						$Error = "District already present";
						$valid=0;
					}
					else
					{
						$UpdateQry = $pdo->prepare("UPDATE district SET DistrictName=:DistrictName
														WHERE RecID=:RecID");
						$UpdateQry->bindValue('RecID',$key);
						$UpdateQry->bindValue('DistrictName',$DistrictName);
						$UpdateQry->execute();

						header("Location:StateDistrictNew.php?Edit=$Edit&StateRecID=$StateRecID");
					}
				}
			}
		}
	}
}

//Count Total child records
$SelectTotalHQQry = $pdo->prepare("SELECT * FROM district WHERE StateRecID=:StateRecID");
$SelectTotalHQQry->bindValue('StateRecID',$StateRecID);
$SelectTotalHQQry->execute();
$TotalDistrict = $SelectTotalHQQry->rowCount();


include('../../common/navigationbar.php');
?>

<script type="text/javascript">



</script>

<Body style="min-width:500px;">
<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item"><a href="../State/StateView.php">State / District</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-thumb-tack text-primary"></i><strong class="h5"> State / District </strong>
				<div class="card-actions">
					<button onClick="window.location='../State/StateView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="StateNewForm" method="post" action="StateDistrictNew.php?Edit=<?php echo $Edit;?>&StateRecID=<?php echo $StateRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					<br/>
			<div class="col-md-12" style="padding-left:2%;">
		
		
<div class="row" >
	
	<div class="col-sm-2" >
		<div class="callout callout-success">
			<small class="text-muted">State</small>
			<br>
			<strong class="h5"><?php echo $StateName;?></strong>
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
						<th width="50%" id="Viewth" style="text-align:left">District</th>
						<th width="15%" id="Viewth" style="text-align:center">Action</th>
					</tr>
				</thead>
				
				<tbody>
					<tr>
						<td id="Viewtd" style="text-align:center">New >></td>
						<td id="Viewtd" style="text-align:center">
						<input type="text" class="form-control form-control-sm" name="DistrictName" id="DistrictName" value="<?php echo $ADistrictName;?>" placeholder="District" autocomplete="off" <?php if($Edit==2){?> disabled="disabled" <?php }?> onKeyPress="return checkAlphaNumeric(event);">
						</td>
						<td id="Viewtd" style="text-align:center">
						<button type="button" <?php if($Edit==2){?> class="btn btn-sm btn-secondary" <?php }else{?>class="btn btn-sm btn-success"<?php }?> name="AddBtn" id="AddBtn" onClick="return DistrictCheckValidation('');" title="ADD" <?php if($Edit==2){?> disabled="disabled" <?php }?>><i class="fa fa-plus"></i>&nbsp;ADD</button>
						</td>
					</tr>
					
					<?php
					$i 		= 0;
					$SrNo 	= 1;
					$SelectDistrictQry = $pdo->prepare("SELECT * 
																FROM district 
																WHERE StateRecID=:StateRecID
																ORDER BY DistrictName");
					$SelectDistrictQry->bindValue('StateRecID',$StateRecID);
					$SelectDistrictQry->execute();
					$SelectDistrictQryDS = $SelectDistrictQry->fetchAll();
					foreach($SelectDistrictQryDS as $row)
					{
					$DRecID				= $row['RecID'];
					$DistrictName 	= $row['DistrictName'];
					
					//Check if this HQ is added in customer or employee
					$CheckInCustomer = $pdo->prepare("SELECT * FROM customer WHERE DistrictRecID=:DRecID");
					$CheckInCustomer->bindValue('DRecID',$DRecID);
					$CheckInCustomer->execute();
					$CustCount = $CheckInCustomer->rowCount();
					
				
					
					?>
					<tr <?php if($Edit!=2){?> onDblClick="EditDistrictChild(<?php echo $i;?>);" <?php } ?>>
						<td id="Viewtd" style="text-align:center"><?php echo $SrNo;?></td>
						<td id="Viewtd" style="text-align:left">
						<label id="<?php echo "DistrictLabel".$i;?>" style="font-weight:400;"><?php echo $DistrictName;?></label>
						<input type="text" class="form-control form-control-sm" name="District[<?php echo $DRecID;?>][DistrictName]" id="<?php echo 'DistrictName'.$i;?>" value="<?php echo $DistrictName;?>" placeholder="District" autocomplete="off" onKeyPress="return checkAlphaNumeric(event);" style="text-align:left;display:none;">
						</td>
						<td id="Viewtd" style="text-align:center">
							<!--Edit and Delete-->
							<button type="button" <?php if($Edit==2){?> class="btn btn-sm btn-outline-secondary" <?php }else{?> class="btn btn-outline-primary btn-sm" <?php }?> name="District[<?php echo $DRecID;?>][EditBtn]" id="<?php echo 'EditBtn'.$i;?>" onClick="EditDistrictChild(<?php echo $i;?>);" title="Modify" style="display:inline;" <?php if($Edit==2){?> disabled="disabled" <?php }?>><i class="fa fa-pencil"></i>
							</button>
							
							<button type="button" <?php if($Edit==2 || $CustCount>0){?> class="btn btn-sm btn-outline-secondary" <?php }else{?> class="btn btn-outline-danger btn-sm" <?php }?> name="District[<?php echo $DRecID;?>][DeleteBtn]" id="<?php echo 'DeleteBtn'.$i;?>" onClick="return deletechkDistrict(<?php echo $i;?>);" title="Delete" style="display:inline;" <?php if($Edit==2 || $CustCount>0){ ?> disabled="disabled" <?php }?>><i class="fa fa-trash"></i>
							</button>
							
							
							
							<!--Save and Cancel Save-->
							<button type="button" class="btn btn-sm btn-success" name="District[<?php echo $DRecID;?>][SaveBtn]" id="<?php echo 'SaveBtn'.$i;?>" style="display:none" title="Save" onClick="return DistrictCheckValidation(<?php echo $i;?>);"><i class="fa fa-check"></i>
							</button>
							
							<button type="button" class="btn btn-sm btn-danger" name="District[<?php echo $DRecID;?>][NotSaveBtn]" id="<?php echo 'NotSaveBtn'.$i;?>" style="display:none" title="Cancel" onClick="cancelfunction(<?php echo $i;?>);"><i class="fa fa-remove"></i>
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
						<button type="button" class="btn btn-secondary" name="back" id="back" value="back" onClick="location.href='StateNew.php?StateRecID=<?php echo $StateRecID;?>&Edit=<?php echo $Edit;?>'"> Back</button>
						&nbsp;&nbsp;
						<button type="button" class="btn btn-primary" name="save" id="save" value="save" <?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="checkTotalDistrict(<?php echo $TotalDistrict;?>)" ><i class="fa fa-check" ></i> Save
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

