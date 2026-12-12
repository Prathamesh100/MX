<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 			= '';
$Edit			= $_GET['Edit'];
$DistributorRecID	= $_GET['DistributorRecID'];


if($DistributorMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$RegionRecID=$TerritoryRecID=$HeadquarterRecID = '';
$valid=0;

$SelectDistributor	= $pdo->prepare("SELECT DistributorName,DistributorCode 
										FROM distributor 
										WHERE RecID=:DistributorRecID");
$SelectDistributor->bindValue('DistributorRecID',$DistributorRecID);
$SelectDistributor->execute();
$SelectDistributorDS	= $SelectDistributor->fetch();
$DistributorName		= $SelectDistributorDS['DistributorName'];
$DistributorCode		= $SelectDistributorDS['DistributorCode'];

if(isset($_POST['AddBtn']))
{
	$RegionRecID	 	= $_POST['RegionRecID'];
	$TerritoryRecID  	= $_POST['TerritoryRecID'];
	$HeadquarterRecID 	= $_POST['HeadquarterRecID'];
	
	if($RegionRecID=='')
	{
		$Error = 'Select Region';
	}
	else if($TerritoryRecID=='')
	{
		$Error='Select Territory';
	}
	else if($HeadquarterRecID=='')
	{
		$Error='Select Headquarter';
	}
	else
	{
		//Check uniqueness
		$UniquenessCheck	= checkDouubleDuplicate('distributor_ch','HeadquarterRecID','DistributorRecID',$HeadquarterRecID,$DistributorRecID,'RecID',-1);
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "Headquarter already present";
			$valid=0;
		}
		else
		{
			$InsertQry = $pdo->prepare("INSERT INTO distributor_ch(DistributorRecID,RegionRecID,TerritoryRecID,HeadquarterRecID) 
											VALUES(:DistributorRecID,:RegionRecID,:TerritoryRecID,:HeadquarterRecID)");
			$InsertQry->bindValue('DistributorRecID',$DistributorRecID);
			$InsertQry->bindValue('RegionRecID',$RegionRecID);
			$InsertQry->bindValue('TerritoryRecID',$TerritoryRecID);
			$InsertQry->bindValue('HeadquarterRecID',$HeadquarterRecID);
			$InsertQry->execute();
			$RegionRecID =$TerritoryRecID=$HeadquarterRecID= '';
			
			header("Location:DistributorChild.php?Edit=$Edit&DistributorRecID=$DistributorRecID");
		}
	}
}


if(isset($_POST['Distributor']))
{
	$DistributorArr = $_POST['Distributor'];

	if($DistributorArr!='')
	{
		foreach($DistributorArr as $key=>$obj)
		{
			
			if(isset($obj['DeleteBtn']))
			{
				
				$CheckRefIntegrityValueEmp	= CheckRefIntegrity('employee','RegionTerritoryHQRecID',$key);
				$CheckRefIntegrityValuecus	= CheckRefIntegrity('customer','RegionTerritoryHQRecID',$key);
					
				if($CheckRefIntegrityValueEmp==TRUE || $CheckRefIntegrityValuecus==TRUE)
				{
					$Error = 'Cannot delete this Headquarter';
				}
				else
				{
					$DeleteHQ = $pdo->prepare("DELETE FROM distributor_ch WHERE RecID=:RecID");
					$DeleteHQ->bindValue('RecID',$key);
					$DeleteHQ->execute();
				}
			}
			
			 if(isset($obj['SaveBtn'])) 
			{
			
				$RegionRecID 		= $obj['RegionRecID'];
				$TerritoryRecID 	= $obj['TerritoryRecID'];
				$HeadquarterRecID	= $obj['HeadquarterRecID'];
				
				$UniquenessCheck= checkDouubleDuplicate('distributor_ch','HeadquarterRecID','DistributorRecID',$HeadquarterRecID,$DistributorRecID,'RecID',$key);
				
				if($RegionRecID=='')
				{
					$Error = 'Select Region';
				}
				else if($TerritoryRecID=='')
				{
					$Error = 'Select Territory';
				}
				else if($HeadquarterRecID=='')
				{
					$Error = 'Select Headquarter';
				}
				else if($UniquenessCheck==TRUE)
				{
					$Error = "Headquarter already present";
					$valid=0;
				}
				else
				{
					//Check uniqueness
			
				
						$UpdateQry = $pdo->prepare("UPDATE distributor_ch SET RegionRecID=:RegionRecID,TerritoryRecID=:TerritoryRecID,
														HeadquarterRecID=:HeadquarterRecID
														WHERE RecID=:RecID");
						$UpdateQry->bindValue('RecID',$key);
						$UpdateQry->bindValue('RegionRecID',$RegionRecID);
						$UpdateQry->bindValue('TerritoryRecID',$TerritoryRecID);
						$UpdateQry->bindValue('HeadquarterRecID',$HeadquarterRecID);
						$UpdateQry->execute();

						header("Location:DistributorChild.php?Edit=$Edit&DistributorRecID=$DistributorRecID");
				
				}
			}
		}
	}
}

//Count Total child records
$SelectTotalChildQry = $pdo->prepare("SELECT * FROM distributor_ch WHERE DistributorRecID=:DistributorRecID");
$SelectTotalChildQry->bindValue('DistributorRecID',$DistributorRecID);
$SelectTotalChildQry->execute();
$TotalChildCount = $SelectTotalChildQry->rowCount();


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
			
			
			<form id="DistributorChildNewForm" method="post" action="DistributorChild.php?Edit=<?php echo $Edit;?>&DistributorRecID=<?php echo $DistributorRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					<br/>
			<div class="col-md-12" style="padding-left:2%;">
		
		
<div class="row" >
	<div class="col-sm-2">
		<div class="callout callout-info">
			<small class="text-muted">Distributor Code</small>
			<br>
			<strong class="h5"><?php echo $DistributorCode;?></strong>
			<div class="chart-wrapper">
				<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
			</div>
		</div>
	</div>
	<div class="col-sm-3" >
		<div class="callout callout-success">
			<small class="text-muted">Distributor Name</small>
			<br>
			<strong class="h5"><?php echo $DistributorName;?></strong>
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
						<th width="25%" id="Viewth" style="text-align:left">Region</th>
						<th width="25%" id="Viewth" style="text-align:left">Territory</th>
						<th width="25%" id="Viewth" style="text-align:left">Headquarter</th>
						<th width="15%" id="Viewth" style="text-align:center">Action</th>
					</tr>
				</thead>
				
				<tbody>
					<tr>
						<td id="Viewtd" style="text-align:center">New >></td>
						<td id="Viewtd" style="text-align:center">
						<select class="form-control" name="RegionRecID" id="RegionRecID" onChange="return RegionChangex('')">
								<option value="">SELECT</option>
								<?php
								$SelectRegionQry = $pdo->prepare("SELECT * FROM region ORDER BY  RegionName");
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
						</td>
						<td id="Viewtd" style="text-align:center">
						<select class="form-control" name="TerritoryRecID" id="TerritoryRecID" onChange="return TerritoryChangex('')">
								<option value="">SELECT</option>
								<?php
								$SelectTerritoryQry = $pdo->prepare("SELECT * FROM region_territory 
																		WHERE RegionRecID=:RegionRecID
																		ORDER BY TerritoryName");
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
						</td>
						
						<td id="Viewtd" style="text-align:center">
						<select class="form-control" name="HeadquarterRecID" id="HeadquarterRecID">
								<option value="">SELECT</option>
								<?php
								$SelectHeadquarterQry = $pdo->prepare("SELECT * FROM region_territory_hq 
																							WHERE RegionRecID=:RegionRecID
																							AND RegionTerritoryRecID=:TerritoryRecID
																							ORDER BY RegionTerritoryHQName");
								$SelectHeadquarterQry->bindValue('RegionRecID',$RegionRecID);
								$SelectHeadquarterQry->bindValue('TerritoryRecID',$TerritoryRecID);
								$SelectHeadquarterQry->execute();
								$SelectHeadquarterQryDS = $SelectHeadquarterQry->fetchAll();
								foreach($SelectHeadquarterQryDS as $hqrow)
								{
									$HRecID				= $hqrow['RecID'];
									$HHeadquarterName	= $hqrow['RegionTerritoryHQName'];
								?>
								<option value="<?php echo $HRecID;?>" <?php if($HRecID==$HeadquarterRecID){?> selected="selected"<?php }?>><?php echo $HHeadquarterName;?></option>
								<?php
								}
								?>
								</select>
						</td>
						
						<td id="Viewtd" style="text-align:center">
						<button type="button" <?php if($Edit==2){?> class="btn btn-sm btn-secondary" disabled="disabled" <?php }else{?>class="btn btn-sm btn-success"<?php }?> name="AddBtn" id="AddBtn" onClick="return DistributorChildValidation('');" title="ADD"><i class="fa fa-plus"></i>&nbsp;ADD</button>
						</td>
					</tr>
					
					<?php
					$i 		= 1;
					$SrNo 	= 1;
					$SelectChildDetailsQry = $pdo->prepare("SELECT dc.RecID as ChildRecID,R.RegionName,R.RecID AS RegionRecID,
																RT.TerritoryName,RT.RecID AS TerritoryRecID,
																RTHQ.RegionTerritoryHQName,RTHQ.RecID as HQRecID
																FROM distributor_ch dc
																LEFT JOIN region R ON R.RecID=dc.RegionRecID
																LEFT JOIN region_territory RT ON RT.RecID=dc.TerritoryRecID
																LEFT JOIN region_territory_hq RTHQ ON RTHQ.RecID=dc.HeadquarterRecID
																WHERE dc.DistributorRecID=:DistributorRecID
																ORDER BY R.RegionName");
					$SelectChildDetailsQry->bindValue('DistributorRecID',$DistributorRecID);
					$SelectChildDetailsQry->execute();
					$SelectChildDetailsQryDS = $SelectChildDetailsQry->fetchAll();
					foreach($SelectChildDetailsQryDS as $row)
					{
					$ChildRecID				= $row['ChildRecID'];
					$RegionName			 	= $row['RegionName'];
					$TerritoryName		 	= $row['TerritoryName'];
					$RegionTerritoryHQName 	= $row['RegionTerritoryHQName'];
					$RegionRecID		 	= $row['RegionRecID'];
					$TerritoryRecID		 	= $row['TerritoryRecID'];
					$HQRecID			 	= $row['HQRecID'];
					
					//Check if this HQ is added in Retail Sale 
					$CheckInRS = $pdo->prepare("SELECT count(*) as RSCOUNT FROM retail_sale_header rsh
												LEFT JOIN retail_sale_ch rsc ON rsc.RetailSaleHDRecID=rsh.RecID
												WHERE rsh.HeadquarterRecID=:RegionTerritoryHQRecID AND rsc.DistributorRecID=:DistributorRecID");
					$CheckInRS->bindValue('RegionTerritoryHQRecID',$HQRecID);
					$CheckInRS->bindValue('DistributorRecID',$DistributorRecID);
					$CheckInRS->execute();
					$CheckInRSDS = $CheckInRS->fetchAll();
					foreach($CheckInRSDS as $rscnt)
					{
						$RetailSaleCount			= $rscnt['RSCOUNT'];
					}
				//	echo $RetailSaleCount;
			
				/*	
					$CheckInPS = $pdo->prepare("SELECT * FROM primarysale WHERE DistributorRecID=:DistributorRecID 
													AND HQRecID=:RegionTerritoryHQRecID");
					$CheckInPS->bindValue('RegionTerritoryHQRecID',$HQRecID);
					$CheckInPS->bindValue('DistributorRecID',$DistributorRecID);
					$CheckInPS->execute();
					$PrimarySaleCount = $CheckInPS->rowCount();
					
					$CheckInEmployee = $pdo->prepare("SELECT * FROM employee WHERE RegionTerritoryHQRecID=:RegionTerritoryHQRecID");
					$CheckInEmployee->bindValue('RegionTerritoryHQRecID',$HQRecID);
					$CheckInEmployee->execute();
					$EmpCount = $CheckInEmployee->rowCount();
					*/					
					?>
					<tr <?php if($Edit!=2){?> onDblClick="EditDistributorChild(<?php echo $i;?>);" <?php } ?>>
						<td id="Viewtd" style="text-align:center"><?php echo $SrNo;?></td>
						
						<td id="Viewtd" style="text-align:left">
						<label id="<?php echo "RegionLabel".$i;?>" style="font-weight:400;"><?php echo $RegionName;?></label>
						<select class="form-control" name="Distributor[<?php echo $ChildRecID?>][RegionRecID]" id="<?php echo 'RegionRecID'.$i;?>" style="text-align:left;display:none;" onChange="RegionChangex('<?php echo $i; ?>')">
								<option value="">SELECT</option>
								<?php
								$SelectRegionQry = $pdo->prepare("SELECT * FROM region ORDER BY  RegionName");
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
								
						
						</td>
						
						<td id="Viewtd" style="text-align:left">
						<label id="<?php echo "TerritoryLabel".$i;?>" style="font-weight:400;"><?php echo $TerritoryName;?></label>
						<select class="form-control"  name="Distributor[<?php echo $ChildRecID?>][TerritoryRecID]" id="<?php echo 'TerritoryRecID'.$i;?>" style="text-align:left;display:none;" onChange="TerritoryChangex('<?php echo $i ?>')">
								<option value="">SELECT</option>
								<?php
								$SelectTerritoryQry = $pdo->prepare("SELECT * FROM region_territory 
																		WHERE RegionRecID=:RegionRecID
																		ORDER BY TerritoryName");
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
						</td>
						
						
						<td id="Viewtd" style="text-align:left">
						<label id="<?php echo "HQLabel".$i;?>" style="font-weight:400;"><?php echo $RegionTerritoryHQName;?></label>
						<select class="form-control" name="Distributor[<?php echo $ChildRecID?>][HeadquarterRecID]" id="<?php echo 'HeadquarterRecID'.$i;?>" style="text-align:left;display:none;">
								<option value="">SELECT</option>
								<?php
								$SelectHeadquarterQry = $pdo->prepare("SELECT * FROM region_territory_hq 
																							WHERE RegionRecID=:RegionRecID
																							AND RegionTerritoryRecID=:TerritoryRecID
																							ORDER BY RegionTerritoryHQName");
								$SelectHeadquarterQry->bindValue('RegionRecID',$RegionRecID);
								$SelectHeadquarterQry->bindValue('TerritoryRecID',$TerritoryRecID);
								$SelectHeadquarterQry->execute();
								$SelectHeadquarterQryDS = $SelectHeadquarterQry->fetchAll();
								foreach($SelectHeadquarterQryDS as $hqrow)
								{
									$HRecID				= $hqrow['RecID'];
									$HHeadquarterName	= $hqrow['RegionTerritoryHQName'];
								?>
								<option value="<?php echo $HRecID;?>" <?php if($HRecID==$HQRecID){?> selected="selected"<?php }?>><?php echo $HHeadquarterName;?></option>
								<?php
								}
								?>
								</select>
						</td>
						<td id="Viewtd" style="text-align:center">
							<!--Edit and Delete-->
							<button type="button" <?php if($Edit==2){?> class="btn btn-sm btn-outline-secondary" disabled="disabled" <?php }else{?> class="btn btn-outline-primary btn-sm" <?php }?> name="Distributor[<?php echo $ChildRecID;?>][EditBtn]" id="<?php echo 'EditBtn'.$i;?>" onClick="EditDistributorChild(<?php echo $i;?>);" title="Modify" style="display:inline;" ><i class="fa fa-pencil"></i>
							</button>
							<!--|| $CustCount>0 || $EmpCount>0 -->
							<button type="button" <?php if($Edit==2 || $RetailSaleCount>0){?> class="btn btn-sm btn-outline-secondary" disabled="disabled" <?php }else{?> class="btn btn-outline-danger btn-sm" <?php }?> name="Distributor[<?php echo $ChildRecID;?>][DeleteBtn]" id="<?php echo 'DeleteBtn'.$i;?>" onClick="return deletechkDisChild(<?php echo $i;?>);"  title="Delete" style="display:inline;"><i class="fa fa-trash"></i>
							</button>
							
							
							
							<!--Save and Cancel Save-->
							<button type="button" class="btn btn-sm btn-success" name="Distributor[<?php echo $ChildRecID;?>][SaveBtn]" id="<?php echo 'SaveBtn'.$i;?>" style="display:none" title="Save" onClick="return DistributorChildValidation(<?php echo $i;?>);"><i class="fa fa-check"></i>
							</button>
						
							<button type="button" class="btn btn-sm btn-danger" name="Distributor[<?php echo $ChildRecID;?>][NotSaveBtn]" id="<?php echo 'NotSaveBtn'.$i;?>" style="display:none" title="Cancel" onClick="cancelfunctionx(<?php echo $i;?>);"><i class="fa fa-remove"></i>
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
						<button type="button" class="btn btn-secondary" name="back" id="back" value="back" onClick="location.href='DistributorNew.php?DistributorRecID=<?php echo $DistributorRecID;?>&Edit=<?php echo $Edit;?>'"> Back</button>
						&nbsp;&nbsp;
						<button type="button" class="btn btn-primary" name="save" id="save" value="save" <?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="checkTotalDistChild(<?php echo $TotalChildCount;?>)" ><i class="fa fa-check" ></i> Save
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
<script type="text/javascript" src="../../js/custom/DistributorChild.js"></script>
