<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($DocumentIndexTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$Error =$CustomerCount= '';
$DocTypeRecID = $RegionRecID= $TerritoryRecID = $RegionTerritoryHQRecID = $DocumentTypeRecID= $Customer = $Status = $DocumentNo = $UploadDateRange= $TrsDateRange= '';
$UDRange=$DocDateRange=0;
$Status 	 = 'Active';

$testdaterange =date('d/m/Y') .' - '. date('d/m/Y');
$uploadeddaterange = date('d/m/Y') .' - '. date('d/m/Y');


$TestDateRangeArr	= explode('-',$testdaterange);
	
	 $TestDateRangeArr[0]	= str_replace('/','-',$TestDateRangeArr[0]);
	 $TestDateRangeArr[1]	= str_replace('/','-',$TestDateRangeArr[1]);
	
	$FromDate			= date('Y-m-d',strtotime($TestDateRangeArr[0])); 
	$ToDate				= date('Y-m-d',strtotime($TestDateRangeArr[1]));
	
$UploadedDateRangeArr	= explode('-',$uploadeddaterange);
	
	 $UploadedDateRangeArr[0]	= str_replace('/','-',$UploadedDateRangeArr[0]);
	 $UploadedDateRangeArr[1]	= str_replace('/','-',$UploadedDateRangeArr[1]);
	
	$UploadedFromDate			= date('Y-m-d',strtotime($UploadedDateRangeArr[0])); 
	$UploadedToDate				= date('Y-m-d',strtotime($UploadedDateRangeArr[1]));


$SelectDocIndexDetailNew	= $pdo->prepare("SELECT d.RecID as DesignationRecID,d.Designation,d.RegionApplicable,d.TerritoryApplicable,
										d.HeadquarterApplicable,r.RegionName,t.TerritoryName,hq.RegionTerritoryHQName,r.RecID AS RegionRecID,
										t.RecID AS TerritoryRecID, hq.RecID AS RegionTerritoryHQRecID,EmployeeName,r.RegionName,e.RecID AS EmployeeRecID
										FROM employee e 
										LEFT JOIN designation d ON d.RecID= e.DesignationRecID
										LEFT JOIN region r ON r.RecID=e.RegionRecID
										LEFT JOIN region_territory t ON t.RecID=e.TerritoryRecID
										LEFT JOIN region_territory_hq hq ON hq.RecID=e.RegionTerritoryHQRecID
										LEFT JOIN user u ON u.EmployeeRecID=e.RecID
										
										WHERE u.RecID=$LoggedInUser");
$SelectDocIndexDetailNew->execute();
$SelectDocIndexDetailNewDS	= $SelectDocIndexDetailNew->fetch();

$vDesignationRecID		= $SelectDocIndexDetailNewDS['DesignationRecID'];
$vDesignation			= $SelectDocIndexDetailNewDS['Designation'];
$vRegionApplicable		= $SelectDocIndexDetailNewDS['RegionApplicable'];
$vTerritoryApplicable	= $SelectDocIndexDetailNewDS['TerritoryApplicable'];
$vHeadquarterApplicable	= $SelectDocIndexDetailNewDS['HeadquarterApplicable'];
$vTerritoryName			= $SelectDocIndexDetailNewDS['TerritoryName'];
$vRegionTerritoryHQName	= $SelectDocIndexDetailNewDS['RegionTerritoryHQName'];
$vRegionRecID			= $SelectDocIndexDetailNewDS['RegionRecID'];
$vTerritoryRecID		= $SelectDocIndexDetailNewDS['TerritoryRecID'];
$vHeadquarterRecID		= $SelectDocIndexDetailNewDS['RegionTerritoryHQRecID'];
$vEmployeeName			= $SelectDocIndexDetailNewDS['EmployeeName'];
$vEmployeeRecID			= $SelectDocIndexDetailNewDS['EmployeeRecID'];
$vRegionName			= $SelectDocIndexDetailNewDS['RegionName'];

if($vRegionApplicable==1)
$RegionRecID =$vRegionRecID;

if($vTerritoryApplicable==1)
$TerritoryRecID =$vTerritoryRecID;

if($vHeadquarterApplicable==1)
$RegionTerritoryHQRecID =$vHeadquarterRecID;

if(isset($_POST['search']))
{
	$testdaterange 			= trim($_POST['daterange']);
	$uploadeddaterange		= trim($_POST['uploadeddaterange']);
	$RegionRecID	 		= trim($_POST['RegionRecID']);
	$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
	$RegionTerritoryHQRecID	= trim($_POST['RegionTerritoryHQRecID']);
	$Status					= trim($_POST['Status']);
	$Customer				= trim($_POST['Customer']);
	
	/*if($Customer!='')
	{
		$CheckCustomerCountTxt	= "SELECT COUNT(*) AS CustomerCount 
									FROM customer 
									WHERE CustomerName='$Customer' ";
		$CheckCustomerCountQry=$pdo->prepare($CheckCustomerCountTxt);
		$CheckCustomerCountQry->execute();
		$CheckCustomerCountQryDS		= $CheckCustomerCountQry->fetch();
		$CustomerCount					= $CheckCustomerCountQryDS['CustomerCount'];
		
		if($CustomerCount>0)
		{
			$Error='Customer Name Not Present in Customer Master';
		}
	}*/
	
	$DocumentNo				= trim($_POST['DocumentNo']);
	$DocumentTypeRecID		= trim($_POST['DocumentTypeRecID']);
	
	if(isset($_POST['DocDateRange']))
	{
	$DocDateRange			= $_POST['DocDateRange'];
	}
	else
	{
	$DocDateRange=0;
	}
	
	if(isset($_POST['UDRange']))
	{
	$UDRange	= $_POST['UDRange'];
	}
	else
	{
	$UDRange=0;
	}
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
	<li class="breadcrumb-item">Transaction</li>
	<li class="breadcrumb-item">Document Index</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-file-text"></i><strong class="h5">Document Index</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						<div class="input-group-btn">
							<div class="btn-group" role="group"> 
								<div class="dropdown dropdown-sm" id="Dropdowndiv" >
									<form name="DocumentIndexPage" id="DocumentIndexPage" action="DocumentIndexView.php" method="post" class="form-horizontal" 
									role="form">
									<input type="hidden" name="CustCount" id="CustCount" value="<?php echo $CustomerCount ?>" />
									<input type="hidden" name="UserRecIDHdn" id="UserRecIDHdn" value="<?php echo $LoggedInUser; ?>" />
									<input type="hidden" name="RegionApplicable" id="RegionApplicable" value="<?php echo $vRegionApplicable;?>">
									<input type="hidden" name="TerritoryApplicable" id="TerritoryApplicable" value="<?php echo $vTerritoryApplicable;?>">
									<input type="hidden" name="HeadquarterApplicable" id="HeadquarterApplicable" value="<?php echo $vHeadquarterApplicable;?>">
									<input type="hidden" name="RegionRecIDHdn" id="RegionRecIDHdn" value="<?php echo $vRegionRecID;?>">
									<input type="hidden" name="TerritoryRecIDHDN" id="TerritoryRecIDHDN" value="<?php echo $vTerritoryRecID;?>">
									<input type="hidden" name="HQRecIDHdn" id="HQRecIDHdn" value="<?php echo $vHeadquarterRecID;?>">
										<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
											<i class="fa fa-filter "></i>&nbsp; Advance Filter
										</button>		
										<div class="dropdown-menu dropdown-menu-right" style="width:450px;">
											<div class="row">
											
											<?php /*?><div class="col-md-12" style="padding-left:20px; padding-right:40px; padding-top:30px;">
											
											
													<div class="input-group" align="left" style="border:0px solid #000000"> 
													
													<div class="form-group checkbox checkbox-info checkbox-square">
													<input type="checkbox" name="DocDateRange" id="DocDateRange" value="1" <?php if($DocDateRange==1){?> checked="checked"<?php }?> />
													<label class="control-label-sm" for="DocDateRange"></label>
													</div>
													
													<label class="control-label-sm" style="padding-top:1%;"   for="daterange"> Document Date Range : </label>
													<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
													<input type="text" id="daterange" name="daterange" class="form-control" placeholder="Date Range" 
													value="<?php echo $testdaterange;?>" required oninput="this.setCustomValidity('')" style="padding-right:3px;"
													 oninvalid="toastr.error('Select Document Date Range!','',{'closeButton':'true'});">
													</div>
											</div>
											
											<div class="col-md-12" style="padding-left:20px; padding-right:40px; padding-top:30px;">
													<div class="input-group" align="left" style="border:0px solid #000000"> 
													
													<div class="form-group checkbox checkbox-info checkbox-square">
													<input type="checkbox" name="UDRange" id="UDRange" value="1" <?php if($UDRange==1){?> checked="checked"<?php }?> />
													<label class="control-label-sm" for="UDRange"></label>
													</div>
													
													<label class="control-label-sm" for="uploadeddaterange" style="padding-top:1%;"  > Uploaded Date Range : &nbsp; </label>
													<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
													<input type="text" id="uploadeddaterange" name="uploadeddaterange" class="form-control" 
													placeholder="Uploaded Date Range" 
													value="<?php echo $uploadeddaterange;?>" required oninput="this.setCustomValidity('')"
													 oninvalid="toastr.error('Select Uploaded Date Range!','',{'closeButton':'true'});">
													</div>
											</div><?php */?>
											
												<div class="col-md-6" style="padding-left:40px;">
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="Customer"> Customer :</label>
													<input type="text" class="form-control form-control-sm" id="Customer" name="Customer" 
													placeholder="Customer" style="width:160px;" value="<?php echo $Customer;?>" 
													onKeyPress="return checkAlphaNumeric();">
													</div>
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="DocumentNo"> Document No :</label>
													<input type="text" class="form-control form-control-sm" id="DocumentNo" name="DocumentNo" 
													placeholder="Document No" style="width:160px;" value="<?php echo $DocumentNo;?>"
													 onKeyPress="return onlyAlphabetwithDot();">
													</div>
													
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="DocumentTypeRecID"> Document Type :</label>
													<select class="form-control form-control-sm" name="DocumentTypeRecID" id="DocumentTypeRecID" style="width:160px;" >
													<option value="">SELECT</option>
													<?php
													$SelectDocumentTypeQry = $pdo->prepare("SELECT * FROM document_type ORDER BY  DocumentType");
													$SelectDocumentTypeQry->execute();
													$SelectDocumentTypeQryDS = $SelectDocumentTypeQry->fetchAll();
													foreach($SelectDocumentTypeQryDS as $dtrow)
													{
														$DTRecID			= $dtrow['RecID'];
														$DTDocumentType		= $dtrow['DocumentType'];
													?>
													<option value="<?php echo $DTRecID;?>" <?php if($DTRecID==$DocumentTypeRecID){?> selected="selected"<?php }?>><?php echo $DTDocumentType;?></option>
													<?php
													}
													?>
													</select>
													</div>
													
													
													<div class="form-group" align="left" style="border:0px solid #000000">
														<label class="control-label-sm"> Status :</label>
														<div class="radio radio-info" style="padding-left:5%" align="left">
														<input type="radio" name="Status" id="Active" value="Active" <?php if($Status=='Active'){?> checked="checked"<?php }?> />
														<label for="Active">Active</label>
														&nbsp;&nbsp;
														<input type="radio" name="Status" id="InActive" value="InActive" <?php if($Status=='InActive'){?> checked="checked"<?php }?> />
														<label for="InActive">InActive</label>
														</div>
													</div>
													
													<div class="form-group">
														<button type="submit" class="btn btn-primary btn-sm" name="search" value="search"><i class="fa fa-search">
														</i>Search</button>
														&nbsp;&nbsp;
														<button type="submit" class="btn btn-outline-danger btn-sm"  id="resetbtn" name="resetbtn" value="resetbtn" 
														onclick="return resetDocumentIndex();">
															<i class="fa fa-undo"></i> Reset
														</button>
													</div>
													
												</div>	
												
												
												<div class="col-md-6" style="padding-right:40px;">	
													<div class="form-group" align="left" style="border:0px solid #000000;display:none" id="RegionDiv">
													<label class="control-label-sm" for="RegionRecID"> Region :</label>
													<select class="form-control form-control-sm" name="RegionRecID" id="RegionRecID" style="width:175px;" 
													oninput="RegionChangeView(getValueById('RegionRecID',''),'1','1');" <?php if($vRegionApplicable==1) {?>readonly <?php }?>>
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
							<div class="form-group" id="RegionTextDiv"  style="display:none">
							<label class="control-label-sm" for="RegionTextDiv"> Region :</label>
								<input type="text" class="form-control form-control" id="RegionText" name="RegionText" 
								placeholder="Region"  readonly="readonly" value="<?php echo $vRegionName;?>"
								 >	
							</div>
													<div class="form-group" align="left" style="border:0px solid #000000;display:none" id="TerritoryDiv">
													<label class="control-label-sm" for="TerritoryRecID"> Territory :</label>
													<select class="form-control form-control-sm" name="TerritoryRecID" id="TerritoryRecID" style="width:175px;" oninput="TerritoryChangeView(getValueById('RegionRecID',''),getValueById('TerritoryRecID',''),'1','1');">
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
								<input type="text" class="form-control form-control" id="TerritoryText" name="TerritoryText" 
								placeholder="Territory" readonly="readonly" value="<?php echo $vTerritoryName;?>"
								 >	
							</div>	
													<div class="form-group" align="left" style="border:0px solid #000000;display:none" id="HeadquarterDiv">
													<label class="control-label-sm" for="RegionTerritoryHQRecID"> Headquarter :</label>
													<select class="form-control form-control-sm" name="RegionTerritoryHQRecID" id="RegionTerritoryHQRecID" 
													style="width:175px;">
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
								<input type="text" class="form-control form-control" id="HeadquarterText" name="HeadquarterText" 
								placeholder="Headquarter" readonly="readonly" value="<?php echo $vRegionTerritoryHQName;?>"
								 >	
							</div>			
													
											
													
												</div>
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>
						&nbsp;&nbsp;
						<button type="button" class="btn btn-success btn-sm" name="newBtn" id="newBtn" onClick="location.href='DocumentIndexNew.php?DocumentIndexRecID=&Edit='"><i class="fa fa-plus"></i>&nbsp; New</button>
						
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onClick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">		
			
			<div class="row ">
											
											<div class="col-md-4" style="padding-left:0px; padding-right:5px; padding-top:20px;">
											
											
													<div class="input-group" align="left" style="border:0px solid #000000"> 
													
													<div class="form-group checkbox checkbox-info checkbox-square">
													<input type="checkbox" name="DocDateRange" id="DocDateRange" value="1" <?php if($DocDateRange==1){?> checked="checked"<?php }?> 
													form="DocumentIndexPage" />
													<label class="control-label-sm" for="DocDateRange"></label>
													</div>
													
													<label class="control-label-sm" style="padding-top:1%;"   for="daterange"> Document Date Range : </label>
													<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
													<input type="text" id="daterange" name="daterange" class="form-control" placeholder="Date Range" form="DocumentIndexPage" 
													value="<?php echo $testdaterange;?>" required oninput="this.setCustomValidity('')" style="padding-right:3px;"
													 oninvalid="toastr.error('Select Document Date Range!','',{'closeButton':'true'});">
													</div>
											</div>
											
											<div class="col-md-4" style="padding-left:0px; padding-right:5px; padding-top:20px;">
													<div class="input-group" align="left" style="border:0px solid #000000"> 
													
													<div class="form-group checkbox checkbox-info checkbox-square">
													<input type="checkbox" name="UDRange" id="UDRange" value="1" <?php if($UDRange==1){?> checked="checked"<?php }?>
													 form="DocumentIndexPage" />
													<label class="control-label-sm" for="UDRange"></label>
													</div>
													
													<label class="control-label-sm" for="uploadeddaterange" style="padding-top:1%;"  > Uploaded Date Range : &nbsp; </label>
													<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
													<input type="text" id="uploadeddaterange" name="uploadeddaterange" class="form-control" 
													placeholder="Uploaded Date Range" form="DocumentIndexPage"
													value="<?php echo $uploadeddaterange;?>" required oninput="this.setCustomValidity('')"
													 oninvalid="toastr.error('Select Uploaded Date Range!','',{'closeButton':'true'});">
													</div>
											</div>
											<div class="col-md-4" style="padding-top:20px;">
											<button type="submit" class="btn btn-primary" name="search" form="DocumentIndexPage" value="search"><i class="fa fa-search">
											</i>Search</button>
											</div>
					</div>		
				
					<form name="DocumentIndexPageTable" id="DocumentIndexPageTable" action="DocumentIndexView.php" method="post" class="form-horizontal" 
					role="form">
				<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
					<table class="table table-striped table-bordered table-hover datatable compact" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						<th width="20%" id="Viewth" style="text-align:left">Document Type</th>
						<th width="15%" id="Viewth" style="text-align:left">Document No.</th>
						<th width="15%" id="Viewth" style="text-align:left">Document Name</th>
						<th width="15%" id="Viewth" style="text-align:left">Date</th>
						<th width="15%" id="Viewth" style="text-align:left">Customer</th>
						<th width="10%" id="Viewth" style="text-align:left">Status</th>
						<th width="15%" id="Viewth" style="text-align:center">Action</th>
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



<script>
$(document).ready(function() {

var RegionApplicable = document.getElementById('RegionApplicable').value;

var TerritoryApplicable = document.getElementById('TerritoryApplicable').value;
var HeadquarterApplicable = document.getElementById('HeadquarterApplicable').value;

		if(RegionApplicable==1)
		 {
			 document.getElementById('RegionTextDiv').style.display= "block";	 
			 var RegionRecID				= document.getElementById('RegionRecIDHdn').value.trim();
		 	 
		 }
		 else
		 {
		 	document.getElementById('RegionDiv').style.display= "block";
			var RegionRecID				= document.getElementById('RegionRecID').value.trim();
		 }
		 
		 if(TerritoryApplicable==1)
		 {
			 document.getElementById('TerritoryTextDiv').style.display= "block";	
			 var TerritoryRecID 			= document.getElementById('TerritoryRecIDHDN').value.trim(); 
		 	
		 }
		 else
		 {
		 	document.getElementById('TerritoryDiv').style.display= "block";
			var TerritoryRecID 			= document.getElementById('TerritoryRecID').value.trim();
		 }
	 
		 if(HeadquarterApplicable==1)
		 {
		 	document.getElementById('HeadquarterTextDiv').style.display= "block";
			var RegionTerritoryHQRecID	= document.getElementById('HQRecIDHdn').value.trim();
			
		 }
		 else
		 {
			document.getElementById('HeadquarterDiv').style.display= "block";
			var RegionTerritoryHQRecID	= document.getElementById('RegionTerritoryHQRecID').value.trim();
				
		 }
	

var daterange				= document.getElementById('daterange').value.trim();
var uploadeddaterange		= document.getElementById('uploadeddaterange').value.trim();
var Customer	 			= document.getElementById('Customer').value.trim();
var DocumentNo	 			= document.getElementById('DocumentNo').value.trim();
var DocumentTypeRecID	 	= document.getElementById('DocumentTypeRecID').value.trim();
var UserEcIDV	 			= document.getElementById('UserRecIDHdn').value.trim();


//var CustomerCount	 	= document.getElementById('CustCount').value.trim();


//alert(CustomerCount);
//alert(Customer);
//var DocDateRange	 	= document.getElementById('DocDateRange');
//var UDRange	 			= document.getElementById('UDRange');



	if($('#DocDateRange').is(':checked'))
	{
		var DocDateRange = 1;
		
	}
	else
	{
		var DocDateRange = 0;	
	}
	
	
	if($('#UDRange').is(':checked'))
	{
		var UDRange = 1;
	}
	else
	{
		var UDRange = 0;	
	}
	
		
	if($('#Active').is(':checked'))
	{
		var Status = 'Active';
	}
	else if($('#InActive').is(':checked'))
	{
		var Status = 'InActive';
	}

	//alert(daterange);
	//alert(uploadeddaterange);
		$('.datatable').DataTable( {
			scrollCollapse: true,
			destroy:true,
			processing: true,
			"order": false,
			"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
			renderer: 'bootstrap',
			"select": {style: 'single'},
			columns: [
						{class: "Viewtd resultstdleft","orderable": false },
						{class: "Viewtd resultstdleft","orderable": false },
						{class: "Viewtd resultstdleft" ,"orderable": false},
						{class: "Viewtd resultstdleft" ,"orderable": false},
						{class: "Viewtd resultstdleft","orderable": false },
						{class: "Viewtd resultstdleft" ,"orderable": false},
						{class: "Viewtd resultstdcenter","orderable": false}
						
					  ],
			ajax:{
					url :"getDocumentIndex.php", // json datasource
					type: "post",  // method  , by default get
					data:{daterange:daterange,uploadeddaterange:uploadeddaterange,RegionRecID:RegionRecID,TerritoryRecID:TerritoryRecID,RegionTerritoryHQRecID:RegionTerritoryHQRecID,Status:Status,Customer:Customer,DocumentNo:DocumentNo,DocumentTypeRecID:DocumentTypeRecID,DocDateRange:DocDateRange,UDRange:UDRange,UserRecID:UserEcIDV},
					
					error: function(jxhr){ // error handling
					alert(jxhr.responseText);
						$(".history-grid-error").html("");
						$(".datatable").append('<tbody class="history-grid-error"><tr><th colspan="7" style="text-align:left">No data found in the server</th></tr></tbody>');					 
						$(".datatable_processing").css("display","none");
						
					}
				},
			serverSide: true,
			paging: true,
			"language": { "emptyTable":     "No data available in table" },
			responsive: true	
		});

});



</script>

<script type="text/javascript" src="../../js/custom/DocumentIndex.js"></script>