<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($CustomerMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ErrorRetain = '';
$RegionRecID = $TerritoryRecID = $RegionTerritoryHQRecID = $CustomerName = $CustomerSegmentRecID='';
$Active = 1;
$Status 	 = 'Active';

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
$RegionTerritoryHQRecID		= $SelectEmpDetailNewDS['RegionTerritoryHQRecID'];
$EmployeeName			= $SelectEmpDetailNewDS['EmployeeName'];
$EmployeeRecID			= $SelectEmpDetailNewDS['EmployeeRecID'];
$RegionName				= $SelectEmpDetailNewDS['RegionName'];


$SelectRTxt1	= "SELECT c.RecID AS CRecID,CustomerName,c.RegionRecID,c.TerritoryRecID,c.RegionTerritoryHQRecID,Active,
						RegionName,TerritoryName,RegionTerritoryHQName,cs.CustomerSegment,cs.RecID as CustomerSegmentRecID,css.CustomerSubSegmentName
						FROM customer c
						LEFT JOIN region r ON r.RecID=c.RegionRecID
						LEFT JOIN region_territory rt ON rt.RecID=c.TerritoryRecID
						LEFT JOIN region_territory_hq rthq ON rthq.RecID=c.RegionTerritoryHQRecID
						LEFT JOIN customer_segment cs ON cs.RecID=c.CustomerSegmentRecID
						LEFT JOIN customer_sub_segment css ON css.RecID=c.CustomerSubSegmentRecID
						WHERE c.RecID!=-1";



if(isset($_POST['search']))
{
	$RegionRecID 			= trim($_POST['RegionRecID']);
	$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
	$RegionTerritoryHQRecID	= trim($_POST['RegionTerritoryHQRecID']);
	$CustomerName			= trim($_POST['CustomerName']);
	$CustomerSegmentRecID	= trim($_POST['CustomerSegmentRecID']);
    $Status					= trim($_POST['Status']);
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
	<li class="breadcrumb-item">Customer</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-user"></i>
				<strong class="h5">Customer</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						<div class="input-group-btn">
							<div class="btn-group" role="group"> 
								<div class="dropdown dropdown-sm" id="Dropdowndiv" >
									<form name="CustomerPage" id="CustomerPage" action="CustomerView.php" method="post" class="form-horizontal" role="form">
										
									<input type="hidden" name="RegionApplicable" id="RegionApplicable" value="<?php echo $RegionApplicable ?>" />
									<input type="hidden" name="TerritoryApplicable" id="TerritoryApplicable" value="<?php echo $TerritoryApplicable ?>" />
									<input type="hidden" name="HeadquarterApplicable" id="HeadquarterApplicable" value="<?php echo $HeadquarterApplicable ?>" />
									
									<input type="hidden" name="LoggedINRegionRecID" id="LoggedINRegionRecID" value="<?php echo $RegionRecID; ?>" />
									<input type="hidden" name="LoggedINTerritoryRecID" id="LoggedINTerritoryRecID" value="<?php echo $TerritoryRecID; ?>" />
									<input type="hidden" name="LoggedINHeadquarterRecID" id="LoggedINHeadquarterRecID" value="<?php echo $RegionTerritoryHQRecID; ?>" />
										<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
											<i class="fa fa-filter "></i>&nbsp; Filter
										</button>		
										<div class="dropdown-menu dropdown-menu-right" style="width:200px;">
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
													
													<div class="form-group" id="HeadquarterTextDiv"  style="display:none">
													<label class="control-label-sm" for="HeadquarterTextDiv"> Headquarter :</label>
														<input type="text" class="form-control form-control" id="HeadquarterText" name="HeadquarterText" style="width:160px;" 
														placeholder="Headquarter" readonly="readonly" value="<?php echo $RegionTerritoryHQName;?>"
														 >	
													</div>
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="CustomerSegmentRecID"> Customer Segment :</label>
													<select class="form-control form-control-sm" name="CustomerSegmentRecID" id="CustomerSegmentRecID" style="width:160px;">
													<option value="">SELECT</option>
													<?php
													$SelectCSQry = $pdo->prepare("SELECT * FROM customer_segment WHERE RecID!=-1
																					ORDER BY CustomerSegment");
													$SelectCSQry->execute();
													$SelectCSQryDS = $SelectCSQry->fetchAll();
													foreach($SelectCSQryDS as $csrow)
													{
														$CSRecID				= $csrow['RecID'];
														$CSCustomerSegment	= $csrow['CustomerSegment'];
													?>
													<option value="<?php echo $CSRecID;?>" <?php if($CSRecID==$CustomerSegmentRecID){?> selected="selected"<?php }?>><?php echo $CSCustomerSegment;?></option>
													<?php
													}
													?>
													</select>
													</div>
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="CustomerName"> Customer Name :</label>
													<input type="text" class="form-control form-control-sm" id="CustomerName" name="CustomerName" maxlength="100" placeholder="Customer Name" style="width:160px;" value="<?php echo $CustomerName;?>" onKeyPress="return checkAlphaSpecialChar();">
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
						<button type="button" class="btn btn-warning btn-sm" name="uploadBtn" id="uploadBtn" onclick="location.href='CustomerUpload.php'">
						<i class="fa fa-upload"></i>&nbsp;Upload</button>&nbsp;&nbsp;
                        <button type="button" class="btn btn-outline-success btn-sm" name="downloadBtn" id="downloadBtn" onclick="location.href='CustomerCSVDump.php'">
						<i class="fa fa-download"></i>&nbsp;Download</button>&nbsp;&nbsp;
						<button type="button" class="btn btn-success btn-sm" name="newBtn" id="newBtn" onclick="location.href='CustomerNew.php?CustomerRecID=&Edit='"><i class="fa fa-plus"></i>&nbsp; New</button>
						
						
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onclick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				
				
					<form name="CustomerPageTable" id="CustomerPageTable" action="CustomerView.php" method="post" class="form-horizontal" role="form">
					<table class="table table-striped table-bordered table-hover datatable compact" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						
						<th width="15%" id="Viewth" style="text-align:left">Region</th>
						<th width="15%" id="Viewth" style="text-align:left">Territory</th>
						<th width="15%" id="Viewth" style="text-align:left">Headquarter</th>
						<th width="25%" id="Viewth" style="text-align:left">Customer Name</th>
						<th width="13%" id="Viewth" style="text-align:left">Customer Segment</th>
						<th width="13%" id="Viewth" style="text-align:left">Customer Sub Segment</th>
						<th width="10%" id="Viewth" style="text-align:center">Action</th>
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

<script type="text/javascript" src="../../js/custom/Customer.js"></script>

<script>



</script>