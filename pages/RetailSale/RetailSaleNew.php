<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$RetailSaleRecID	= $_GET['RetailSaleRecID'];
$BtnType			= $_GET['BtnType'];

if($RetailSaleTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$RegionName = $TerritoryName = $RegionTerritoryHQName = $YearMonthRecID = '';
$valid=0;
$RegionSpecific = $TerritorySpecific = $HQSpecific = 0;

$CurrentDate = date('Y-m-d');
$AddedOnDateTime = date('Y-m-d H:i:s');
//Check Designation of logged in user and if sales officer, display logged in users region territory HQ in resp DD.
$CheckLoggedInUserDetails = $pdo->prepare("SELECT EmployeeRecID,e.RegionRecID,e.TerritoryRecID,e.RegionTerritoryHQRecID,
												RegionName,TerritoryName,RegionTerritoryHQName,d.RegionApplicable,d.TerritoryApplicable,
												d.HeadquarterApplicable
												FROM user u 
												LEFT JOIN employee e ON e.RecID=u.EmployeeRecID
												LEFT JOIN designation d ON d.RecID= e.DesignationRecID
												LEFT JOIN region r ON r.RecID=e.RegionRecID
												LEFT JOIN region_territory rt ON rt.RecID=e.TerritoryRecID
												LEFT JOIN region_territory_hq rthq ON rthq.RecID=e.RegionTerritoryHQRecID
												WHERE u.RecID=:loggedInUser");
$CheckLoggedInUserDetails->bindValue('loggedInUser',$LoggedInUser);
$CheckLoggedInUserDetails->execute();
$CheckLoggedInUserDetailsDS 	= $CheckLoggedInUserDetails->fetch();
$LogInRegionRecID				= $CheckLoggedInUserDetailsDS['RegionRecID'];
$LogInTerritoryRecID			= $CheckLoggedInUserDetailsDS['TerritoryRecID'];
$LogInRegionTerritoryHQRecID	= $CheckLoggedInUserDetailsDS['RegionTerritoryHQRecID'];
$RegionNamePart					= $CheckLoggedInUserDetailsDS['RegionName'];
$RegionName						= $RegionNamePart;
$TerritoryName					= $CheckLoggedInUserDetailsDS['TerritoryName'];
$RegionTerritoryHQName			= $CheckLoggedInUserDetailsDS['RegionTerritoryHQName'];

$RegionApplicable				= $CheckLoggedInUserDetailsDS['RegionApplicable'];
$TerritoryApplicable			= $CheckLoggedInUserDetailsDS['TerritoryApplicable'];
$HeadquarterApplicable			= $CheckLoggedInUserDetailsDS['HeadquarterApplicable'];


if($RetailSaleRecID!='')
{
	$SelectHeaderDetails = $pdo->prepare("SELECT RegionRecID,TerritoryRecID,HeadquarterRecID,FinYearMonthRecID FROM retail_sale_header WHERE RecID=:RecID");
	$SelectHeaderDetails->bindValue('RecID',$RetailSaleRecID);
	$SelectHeaderDetails->execute();
	$SelectHeaderDetailsDS 			= $SelectHeaderDetails->fetch();
	$LogInRegionRecID 				= $SelectHeaderDetailsDS['RegionRecID'];
	$LogInTerritoryRecID			= $SelectHeaderDetailsDS['TerritoryRecID'];
	$LogInRegionTerritoryHQRecID	= $SelectHeaderDetailsDS['HeadquarterRecID'];
	$YearMonthRecID					= $SelectHeaderDetailsDS['FinYearMonthRecID'];
}

if(isset($_POST['next']))
{
	$YearMonthRecID = trim($_POST['YearMonthRecID']);
	
	if($YearMonthRecID=='')
	{
		$Error = 'Select Month';
	}
	else
	{
		if($RetailSaleRecID=='')
		{
			//Insert record in header
			$InsertHeader = $pdo->prepare("INSERT INTO retail_sale_header(FinYearMonthRecID,RegionRecID,TerritoryRecID,HeadquarterRecID,SORecID,
											AddedOnDateTime,AddedByUserRecID)
											VALUES(:FinYearMonthRecID,:RegionRecID,:TerritoryRecID,:HeadquarterRecID,:SORecID,:AddedOnDateTime,:AddedByUserRecID)");
			$InsertHeader->bindValue('FinYearMonthRecID',$YearMonthRecID);
			$InsertHeader->bindValue('RegionRecID',$LogInRegionRecID);
			$InsertHeader->bindValue('TerritoryRecID',$LogInTerritoryRecID);
			$InsertHeader->bindValue('HeadquarterRecID',$LogInRegionTerritoryHQRecID);
			$InsertHeader->bindValue('SORecID',$LoggedInUser);
			$InsertHeader->bindValue('AddedOnDateTime',$AddedOnDateTime);
			$InsertHeader->bindValue('AddedByUserRecID',$LoggedInUser);
			$InsertHeader->execute();
			
			$RetailSaleRecID = $pdo->lastInsertId();
		}
		else
		{
			//Update record in header
			$UpdateHeader = $pdo->prepare("UPDATE retail_sale_header SET FinYearMonthRecID=:FinYearMonthRecID,RegionRecID=:RegionRecID,
												TerritoryRecID=:TerritoryRecID,HeadquarterRecID=:HeadquarterRecID,
												LastEditedByUserRecID=:LastEditedByUserRecID
												WHERE RecID=:RecID");
			$UpdateHeader->bindValue('RecID',$RetailSaleRecID);
			$UpdateHeader->bindValue('FinYearMonthRecID',$YearMonthRecID);
			$UpdateHeader->bindValue('RegionRecID',$LogInRegionRecID);
			$UpdateHeader->bindValue('TerritoryRecID',$LogInTerritoryRecID);
			$UpdateHeader->bindValue('HeadquarterRecID',$LogInRegionTerritoryHQRecID);
			$UpdateHeader->bindValue('LastEditedByUserRecID',$LoggedInUser);
			$UpdateHeader->execute();
		}
		$BtnType='AddP';
		
		if(!headers_sent())	
		{
			header("Location:RetailSaleChild.php?RetailSaleRecID=$RetailSaleRecID&Edit=$Edit&BtnType=$BtnType");
		}
		else
		{
			echo "<script>window.location.href='RetailSaleChild.php?RetailSaleRecID=$RetailSaleRecID&Edit=$Edit&BtnType=$BtnType';</script>";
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
	<li class="breadcrumb-item">Transaction</li>
	<li class="breadcrumb-item"><a href="../RetailSale/RetailSaleView.php">Retail Sale</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-charts"></i><strong class="h5"> Retail Sale </strong>
				<div class="card-actions">
					<button onClick="window.location='../RetailSale/RetailSaleView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="RetailSaleNewForm" method="post" action="RetailSaleNew.php?Edit=<?php echo $Edit;?>&RetailSaleRecID=<?php echo $RetailSaleRecID; ?>&BtnType=<?php echo $BtnType;?>" enctype="multipart/form-data">
			<input type="hidden" name="RegionApplicableHdn" id="RegionApplicableHdn" value="<?php echo $RegionApplicable ?>" >
			<input type="hidden" name="TerritoryApplicableHdn" id="TerritoryApplicableHdn" value="<?php echo $TerritoryApplicable ?>" >
			<input type="hidden" name="HeadquarterApplicableHdn" id="HeadquarterApplicableHdn" value="<?php echo $HeadquarterApplicable ?>" >
			
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-6">
							
							<div class="form-group" id="RegionDiv" style="display:none">
								<label class="form-control-label" for="RegionRecID">Region <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="RegionRecID" id="RegionRecID"  tabindex="3" oninput="RegionChange(getValueById('RegionRecID',''),'1','1');" <?php if($Edit==2 ) { ?> disabled="disabled" <?php }?>>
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
								<option value="<?php echo $RRecID;?>" <?php if($RRecID==$LogInRegionRecID){?> selected="selected"<?php }?>><?php echo $RRegionName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							
							<div class="form-group" id="RegionTextDiv">
								<label class="form-control-label" for="RegionName">Region </label>
								<input type="text" class="form-control" name="RegionName" id="RegionName" value="<?php echo $RegionName;?>" readonly="" >							
								<input type="hidden" name="RegionRecIDHid" id="RegionRecIDHid" value="<?php echo $LogInRegionRecID;?>" />
							</div>
							
							
							
							<div class="form-group" id="TerritoryDiv"  style="display:none">
								<label class="form-control-label" for="TerritoryRecID">Territory <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="TerritoryRecID" id="TerritoryRecID"
								<?php if($Edit==2 ) { ?> disabled="disabled" <?php }?>
								 oninvalid="toastr.error('Select Territory!','',{'closeButton':'true'});" tabindex="4" oninput="TerritoryChange(getValueById('RegionRecID',''),getValueById('TerritoryRecID',''),'1','1');">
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
								<option value="<?php echo $TRecID;?>" <?php if($TRecID==$LogInTerritoryRecID){?> selected="selected"<?php }?>><?php echo $TTerritoryName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							
							<div class="form-group" id="TerritoryTextDiv">
								<label class="form-control-label" for="TerritoryName">Territory </label>
								<input type="text" class="form-control" name="TerritoryName" id="TerritoryName" value="<?php echo $TerritoryName;?>" readonly="" >	
								<input type="hidden" name="TerritoryRecIDHid" id="TerritoryRecIDHid" value="<?php echo $LogInTerritoryRecID;?>" />
							</div>
							
							
							<div class="form-group" id="HeadquarterDiv"  style="display:none">
								<label class="form-control-label" for="RegionTerritoryHQRecID">Headquarter <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="RegionTerritoryHQRecID" id="RegionTerritoryHQRecID" oninvalid="toastr.error('Select Headquarter!','',{'closeButton':'true'});" tabindex="5" <?php if($Edit==2 ) { ?> disabled="disabled" <?php } ?> >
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

								<option value="<?php echo $HRecID;?>" <?php if($HRecID==$LogInRegionTerritoryHQRecID){?> selected="selected"<?php }?>><?php echo $HRegionTerritoryHQName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group" id="HeadquarterTextDiv">
								<label class="form-control-label" for="RegionTerritoryHQName">Headquarter </label>
								<input type="text" class="form-control" name="RegionTerritoryHQName" id="RegionTerritoryHQName" value="<?php echo $RegionTerritoryHQName;?>" readonly="" >	
								<input type="hidden" name="RegionTerritoryHQRecIDHid" id="RegionTerritoryHQRecIDHid" value="<?php echo $LogInRegionTerritoryHQRecID;?>" />
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="YearMonthRecID"> Year - Month <font style="color:#FF0000">*</font></label>
								<select class="form-control" name="YearMonthRecID" id="YearMonthRecID" required oninvalid="toastr.error('Select Month!','',{'closeButton':'true'});" >
								<option value="">SELECT</option>
								<?php
								$SelectYearMonthQry = $pdo->prepare("SELECT fym.RecID AS FYMRecID,FinYear,MonthName 
																		FROM fin_year_month fym 
																		LEFT JOIN fin_year fy ON fy.RecID=fym.FinYearRecID
																		ORDER BY FYMRecID");
								$SelectYearMonthQry->execute();
								$SelectYearMonthQryDS = $SelectYearMonthQry->fetchAll();
								foreach($SelectYearMonthQryDS as $ymrow)
								{
									$FYMRecID		= $ymrow['FYMRecID'];
									$FYMFinYear		= $ymrow['FinYear'];
									$FYMMonthName	= $ymrow['MonthName'];
								?>
								<option value="<?php echo $FYMRecID;?>" <?php if($FYMRecID==$YearMonthRecID){?> selected="selected"<?php }?>><?php echo $FYMFinYear.' - '.$FYMMonthName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							
							

							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="next" id="next" value="next" data-toggle="modal" data-target="#largeModal" onClick="openModal();" <?php if($Edit==2){?> disabled="disabled" <?php }?> ><i class="fa fa-check" ></i> Next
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

<script type="text/javascript" src="../../js/custom/RetailSale.js"></script>
