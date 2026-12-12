<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($DistributorMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ErrorRetain = '';
$RegionRecID = $TerritoryRecID = $DistributorName = '';
$Active = 1;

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

$SelectRTxt1	= "SELECT d.RecID AS DRecID,DistributorCode,DistributorName,d.RegionRecID,d.TerritoryRecID,Active,
						RegionName,TerritoryName,RegionTerritoryHQName
						FROM distributor d
						LEFT JOIN region r ON r.RecID=d.RegionRecID
						LEFT JOIN region_territory rt ON rt.RecID=d.TerritoryRecID
						LEFT JOIN region_territory_hq hq ON hq.RecID=d.HeadquarterRecID
						WHERE d.RecID!=-1";



if(isset($_POST['search']))
{
	$RegionRecID 		= trim($_POST['RegionRecID']);
	$TerritoryRecID 	= trim($_POST['TerritoryRecID']);
	$DistributorName	= trim($_POST['DistributorName']);
	$HeadquarterRecID	= trim($_POST['HeadquarterRecID']);
	
	if(isset($_POST['Status']))
	{
		$Active = 1;
	}
	else
	{
		$Active = 0;
	}
}
/*
if($RegionRecID!='')
{
	$SelectRTxt1.=" AND d.RegionRecID=:RegionRecID";
}

if($TerritoryRecID!='')
{
	$SelectRTxt1.=" AND d.TerritoryRecID=:TerritoryRecID";
}

if($DistributorName!='')
{
	$SelectRTxt1.=" AND d.DistributorName LIKE '$DistributorName%'";
}

if($Active==1 || $Active==0)
{
	$SelectRTxt1.=" AND d.Active=:Active";
}

$SelectRTxt1.=" ORDER BY RegionName,TerritoryName,DistributorCode";
$SelectRQry1	= $pdo->prepare($SelectRTxt1);

if($RegionRecID!='')
{
	$SelectRQry1->bindValue('RegionRecID',$RegionRecID);
}

if($TerritoryRecID!='')
{
	$SelectRQry1->bindValue('TerritoryRecID',$TerritoryRecID);
}

if($Active==1 || $Active==0)
{
	$SelectRQry1->bindValue('Active',$Active);
}

$SelectRQry1->execute();
$SelectRQry1DS1	= $SelectRQry1->fetchAll();
*/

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
	<li class="breadcrumb-item">Distributor</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-sitemap"></i>
				<strong class="h5">Distributor</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						<div class="input-group-btn">
							<div class="btn-group" role="group"> 
								<div class="dropdown dropdown-sm" id="Dropdowndiv" >
									<form name="DistributorPage" id="DistributorPage" action="DistributorView.php" method="post" class="form-horizontal" role="form">
									
									<input type="hidden" name="RegionApplicable" id="RegionApplicable" value="<?php echo $RegionApplicable ?>" />
									<input type="hidden" name="TerritoryApplicable" id="TerritoryApplicable" value="<?php echo $TerritoryApplicable ?>" />
									<input type="hidden" name="HeadquarterApplicable" id="HeadquarterApplicable" value="<?php echo $HeadquarterApplicable ?>" />
									
									<input type="hidden" name="LoggedINRegionRecID" id="LoggedINRegionRecID" value="<?php echo $RegionRecID; ?>" />
									<input type="hidden" name="LoggedINTerritoryRecID" id="LoggedINTerritoryRecID" value="<?php echo $TerritoryRecID; ?>" />
									<input type="hidden" name="LoggedINHeadquarterRecID" id="LoggedINHeadquarterRecID" value="<?php echo $HeadquarterRecID; ?>" />
									
										<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
											<i class="fa fa-filter "></i>&nbsp; Filter
										</button>		
										<div class="dropdown-menu dropdown-menu-right" style="width:400px;">
											<div class="row">
												<div class="col-md-6" style="padding-left:40px;">
													<div class="form-group" id="RegionDiv" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="RegionRecID"> Region :</label>
													<select class="form-control form-control-sm" name="RegionRecID" id="RegionRecID" style="width:160px;">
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
													
													<div class="form-group" id="RegionTextDiv" style="display:none;" >
													<label class="control-label-sm" for="RegionTextDiv"> Region :</label>
														<input type="text" class="form-control form-control" id="RegionText" name="RegionText" style="width:160px;" 
														placeholder="Region"  readonly="readonly" value="<?php echo $RegionName;?>"
														 >	
													</div>
													
													<div class="form-group" id="TerritoryDiv" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="TerritoryRecID"> Territory :</label>
													<select class="form-control form-control-sm" name="TerritoryRecID" id="TerritoryRecID" style="width:160px;">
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
													
													<div class="form-group" id="TerritoryTextDiv"  style="display:none">
													<label class="control-label-sm" for="TerritoryText"> Territory :</label>
														<input type="text" class="form-control form-control" id="TerritoryText" name="TerritoryText" style="width:160px;"
														placeholder="Territory" readonly="readonly" value="<?php echo $TerritoryName;?>"
														 >	
													</div>
													
													
													<div class="form-group" id="HeadquarterDiv" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="HeadquarterRecID"> Headquarter :</label>
													<select class="form-control form-control-sm" name="HeadquarterRecID" id="HeadquarterRecID" style="width:160px;">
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
														$HQRecID			= $hqrow['RecID'];
														$THQName			= $hqrow['RegionTerritoryHQName'];
													?>
													<option value="<?php echo $HQRecID;?>" <?php if($HQRecID==$HeadquarterRecID){?> selected="selected"<?php }?>><?php echo $THQName;?></option>
													<?php
													}
													?>
													</select>
													</div>
													
													<div class="form-group" id="HeadquarterTextDiv"  style="display:none">
													<label class="control-label-sm" for="HeadquarterTextDiv"> Headquarter :</label>
														<input type="text" class="form-control form-control" id="HeadquarterText" name="HeadquarterText" style="width:160px;" 
														placeholder="Headquarter" readonly="readonly" value="<?php echo $RegionTerritoryHQName;?>"
														 >	
													</div>
													
													<div class="form-group">
													<button type="submit" class="btn btn-primary btn-sm" name="search" value="search"><i class="fa fa-search"></i>Search</button>
													&nbsp;&nbsp;
													<button type="submit" class="btn btn-outline-danger btn-sm"  id="resetbtn" name="resetbtn" value="resetbtn">
														<i class="fa fa-undo"></i> Reset
													</button>
													</div>
													
												</div>
												
												<div class="col-md-6" style="padding-right:40px;">	
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="DistributorName"> Distributor Name :</label>
													<input type="text" class="form-control form-control-sm" id="DistributorName" name="DistributorName" maxlength="100" placeholder="Distributor Name" style="width:160px;" value="<?php echo $DistributorName;?>" onKeyPress="return checkAlphaSpecialChar();">
													</div>
													
													<div class="form-group" align="left" style="border:0px solid #000000">
														<label class="control-label-sm"> Status :</label>
														<div class="form-group checkbox checkbox-info checkbox-square" style="padding-left:15%" align="left">
														<input type="checkbox" name="Status" id="Status" value="<?php echo $Active;?>" <?php if($Active==1){?> checked="checked"<?php }?> /><label class="control-label-sm" for="Status">Active</label>
														</div>
													</div>
											
													
												</div>
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>
						&nbsp;&nbsp;
							<button type="button" class="btn btn-warning btn-sm" name="uploadBtn" id="uploadBtn" onclick="location.href='DistributorUpload.php'">
							<i class="fa fa-upload"></i>&nbsp; Upload</button>
							&nbsp;&nbsp;
						<button type="button" class="btn btn-success btn-sm" name="newBtn" id="newBtn" onclick="location.href='DistributorNew.php?DistributorRecID=&Edit='"><i class="fa fa-plus"></i>&nbsp; New</button>
						
					
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onclick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				
				
					<form name="DistributorPageTable" id="DistributorPageTable" action="DistributorView.php" method="post" class="form-horizontal" role="form">
					<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						
						<?php /*?><th width="15%" id="Viewth" style="text-align:left">Region</th>
						<th width="15%" id="Viewth" style="text-align:left">Territory</th>
						<th width="15%" id="Viewth" style="text-align:left">Headquarter</th><?php */?>
						<th width="30%" id="Viewth" style="text-align:left">Code</th>
						<th width="30%" id="Viewth" style="text-align:left">Name</th>
						<th width="15%" id="Viewth" style="text-align:center">Status</th>
						<th   width="15%" id="Viewth" style="text-align:center">Action</th>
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
<script type="text/javascript" src="../../js/custom/Distributor.js"></script>
<script>


</script>