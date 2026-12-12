<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($EmployeeMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ErrorRetain = '';
$RegionRecID = $TerritoryRecID = $RegionTerritoryHQRecID = $EmployeeCode = $EmployeeName = '';
$Status 	 = 'Active';


$SelectRTxt1	= "SELECT RegionName,TerritoryName,RegionTerritoryHQName,EmployeeCode,EmployeeName,Username,Designation
						FROM employee e
						LEFT JOIN region r ON r.RecID=e.RegionRecID
						LEFT JOIN region_territory rt ON rt.RecID=e.TerritoryRecID
						LEFT JOIN region_territory_hq rthq ON rthq.RecID=e.RegionTerritoryHQRecID
						LEFT JOIN designation d ON d.RecID=e.DesignationRecID
						WHERE e.RecID!=-1";



if(isset($_POST['search']))
{
	$RegionRecID 			= trim($_POST['RegionRecID']);
	$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
	$RegionTerritoryHQRecID	= trim($_POST['RegionTerritoryHQRecID']);
	$Status					= trim($_POST['Status']);
	$EmployeeCode			= trim($_POST['EmployeeCode']);
	$EmployeeName			= trim($_POST['EmployeeName']);
}


include('../../common/navigationbar.php');
?>
<style>
.resultstdright
{
	text-align:right; 
	vertical-align:middle;
	padding:0px;
}
.resultstdleft
{
	text-align:left; 
	vertical-align:middle;
	padding:0px;
}
.resultstdcenter
{
	text-align:center; 
	vertical-align:middle;
	padding: 0px;
}

.Viewtd
{
padding-bottom:2px;
padding-top:2px;
padding-right:4px;
padding-left:4px;
}

  th, td { white-space: nowrap !important;
  padding:0px; }
  
</style>
<link href="../../css/jquery.dataTables.min.css" rel="stylesheet">
<script type="text/javascript">
</script>
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item">Employee</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="icon-user"></i><strong class="h5">Employee</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						<div class="input-group-btn">
							<div class="btn-group" role="group"> 
								<div class="dropdown dropdown-sm" id="Dropdowndiv" >
									<form name="EmployeePage" id="EmployeePage" action="EmployeeView.php" method="post" class="form-horizontal" role="form">
										<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
											<i class="fa fa-filter "></i>&nbsp; Filter
										</button>		
										<div class="dropdown-menu dropdown-menu-right" style="width:200px;">
											<div class="row">
												<div class="col-md-6" style="padding-left:40px;">
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="RegionRecID"> Region :</label>
													<select class="form-control form-control-sm" name="RegionRecID" id="RegionRecID" style="width:160px;" oninput="RegionChange(getValueById('RegionRecID',''),'1','1');">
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
													</div>
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="TerritoryRecID"> Territory :</label>
													<select class="form-control form-control-sm" name="TerritoryRecID" id="TerritoryRecID" style="width:160px;" oninput="TerritoryChange(getValueById('RegionRecID',''),getValueById('TerritoryRecID',''),'1','1');">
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
													</div>
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="RegionTerritoryHQRecID"> Headquarter :</label>
													<select class="form-control form-control-sm" name="RegionTerritoryHQRecID" id="RegionTerritoryHQRecID" style="width:160px;">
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
													
													
													<div class="form-group" align="left" style="border:0px solid #000000">
														<label class="control-label-sm"> Status :</label>
														<div class="radio radio-info" style="padding-left:15%" align="left">
														<input type="radio" name="Status" id="Active" value="Active" <?php if($Status=='Active'){?> checked="checked"<?php }?> />
														<label for="Active">Active</label>
														&nbsp;&nbsp;
														<input type="radio" name="Status" id="All" value="All" <?php if($Status=='All'){?> checked="checked"<?php }?> />
														<label for="All">All</label>
														</div>
													</div>
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="EmployeeCode"> Employee Code :</label>
													<input type="text" class="form-control form-control-sm" id="EmployeeCode" name="EmployeeCode" maxlength="100" placeholder="Employee Code" style="width:160px;" value="<?php echo $EmployeeCode;?>" onKeyPress="return checkAlphaNumeric();">
													</div>
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="EmployeeName"> Employee Name :</label>
													<input type="text" class="form-control form-control-sm" id="EmployeeName" name="EmployeeName" maxlength="100" placeholder="Employee Name" style="width:160px;" value="<?php echo $EmployeeName;?>" onKeyPress="return onlyAlphabetwithDot();">
													</div>
													
											
													<div class="form-group">
														<button type="submit" class="btn btn-primary btn-sm" name="search" value="search"><i class="fa fa-search"></i>Search</button>
														&nbsp;&nbsp;
														<button type="submit" class="btn btn-outline-danger btn-sm"  id="resetbtn" name="resetbtn" value="resetbtn">
															<i class="fa fa-undo"></i> Reset
														</button>
													</div>
												</div>
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>
						&nbsp;&nbsp;
						<button type="button" class="btn btn-warning btn-sm" name="uploadBtn" id="uploadBtn" onclick="location.href='EmployeeUpload.php'">
						<i class="fa fa-upload"></i>&nbsp;Upload</button>
						&nbsp;&nbsp;
						<button type="button" class="btn btn-success btn-sm" name="newBtn" id="newBtn" onclick="location.href='EmployeeNew.php?EmployeeRecID=&Edit='"><i class="fa fa-plus"></i>&nbsp; New</button>
						
						
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onclick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				
				
					<form name="EmployeePageTable" id="EmployeePageTable" action="EmployeeView.php" method="post" class="form-horizontal" role="form">
					<table class="table table-striped table-bordered table-hover datatable compact" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						<th width="12%" id="Viewth" style="text-align:left">Region</th>
						<th width="12%" id="Viewth" style="text-align:left">Territory</th>
						<th width="15%" id="Viewth" style="text-align:left">Headquarter</th>
						<th width="12%" id="Viewth" style="text-align:left">Code</th>
						<th width="20%" id="Viewth" style="text-align:left">Name</th>
						<th width="10%" id="Viewth" style="text-align:left">Username</th>
						<th width="12%" id="Viewth" style="text-align:left">Designation</th>
						<th id="Viewth" style="text-align:center">Action</th>
					</tr>
					</thead>
					
					<tbody>
					</tbody>
					</table>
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