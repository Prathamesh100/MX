<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($PurchaseOrderTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}
$EditPostedPORight=$EditPostedPOAccess;
$ErrorRetain = '';
$RegionRecID= $TerritoryRecID = $RegionTerritoryHQRecID= $TrsDateRange= $CompanyRecID='';

$testdaterange = date('d/m/Y') .' - '. date('d/m/Y');
	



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

if(isset($_POST['search']) || isset($_POST['deletebutton']))
{
	$testdaterange 			= trim($_POST['daterange']);
	$RegionRecID	 		= trim($_POST['RegionRecID']);
	$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
	$RegionTerritoryHQRecID	= trim($_POST['RegionTerritoryHQRecID']);
	$CompanyRecID			= trim($_POST['CompanyRecID']);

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
  padding:0px;
  div.dataTables_wrapper {
        width: 400px !important;
        margin: 0 auto; }
  

  
</style>
<link href="../../css/jquery.dataTables.min.css" rel="stylesheet">
<script type="text/javascript">
</script>
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Transaction</li>
	<li class="breadcrumb-item">Purchase Order</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-list-alt"></i><strong class="h5">Purchase Order</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						<div class="input-group-btn">
							<div class="btn-group" role="group"> 
								<div class="dropdown dropdown-sm" id="Dropdowndiv" >
									<form name="PurchaseOrderPage" id="PurchaseOrderPage" action="PurchaseOrderView.php" method="post" class="form-horizontal" 
									role="form">
									<input type="hidden" name="LoggedInUser" id="LoggedInUser" value="<?php echo $LoggedInUser ?>"/>
									<input type="hidden" name="LogInDesignationRecID" id="LogInDesignationRecID" value="<?php echo $vDesignationRecID ?>" />
									<input type="hidden" name="RegionApplicable" id="RegionApplicable" value="<?php echo $vRegionApplicable;?>">
									<input type="hidden" name="TerritoryApplicable" id="TerritoryApplicable" value="<?php echo $vTerritoryApplicable;?>">
									<input type="hidden" name="HeadquarterApplicable" id="HeadquarterApplicable" value="<?php echo $vHeadquarterApplicable;?>">
									<input type="hidden" name="RegionRecIDHdn" id="RegionRecIDHdn" value="<?php echo $vRegionRecID;?>">
									<input type="hidden" name="TerritoryRecIDHdn" id="TerritoryRecIDHdn" value="<?php echo $vTerritoryRecID;?>">
									<input type="hidden" name="HQRecIDHdn" id="HQRecIDHdn" value="<?php echo $vHeadquarterRecID;?>">
									
										<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
											<i class="fa fa-filter "></i>&nbsp; Advance Filter
										</button>		
										<div class="dropdown-menu dropdown-menu-right" style="width:220px;">
											<div class="row">
											
											
											
											
												<div class="col-md-12" style="padding-left:40px;">
												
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
														<input type="text" class="form-control form-control" id="RegionText" name="RegionText" style="width:175px;"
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
														<input type="text" class="form-control form-control" id="TerritoryText" name="TerritoryText" style="width:175px;"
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
														<input type="text" class="form-control form-control" id="HeadquarterText" name="HeadquarterText" style="width:175px;"
														placeholder="Headquarter" readonly="readonly" value="<?php echo $vRegionTerritoryHQName;?>"
														 >	
													</div>	
													
													<div class="form-group " align="left" style="border:0px solid #000000;" id="CompanyDiv">
													<label class="control-label-sm" for="CompanyRecID">Company Unit </label>
													<select class="form-control form-control-sm" name="CompanyRecID" id="CompanyRecID"  style="width:175px;">
													<option value="">SELECT</option>
													<?php
													$SelectCQry = $pdo->prepare("SELECT RecID,CompanyAlias FROM company_unit ORDER BY CompanyAlias");
													$SelectCQry->execute();
													$SelectCQryDS = $SelectCQry->fetchAll();
													foreach($SelectCQryDS as $rrow)
													{
														$CRecID			= $rrow['RecID'];
														$CCompanyAliasName	= $rrow['CompanyAlias'];
													?>
													<option value="<?php echo $CRecID;?>" <?php if($CRecID==$CompanyRecID){?> selected="selected"<?php }?>><?php echo $CCompanyAliasName;?></option>
													<?php
													}
													?>
													</select>
												</div>		

													
													<div class="form-group">
														<button type="submit" class="btn btn-primary btn-sm" name="search" value="search"><i class="fa fa-search">
														</i>Search</button>
														&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														<button type="submit" class="btn btn-outline-danger btn-sm"  id="resetbtn" name="resetbtn" 
														value="resetbtn" onclick="return resetPrimarySale();">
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
						<button type="button" class="btn btn-success btn-sm" name="newBtn" id="newBtn" onClick="location.href='PurchaseOrderNewEdit.php?Edit=&PurchaseOrderRecID=&PrevPORecID=&vmode='"> 
						<i class="fa fa-plus"></i>&nbsp; New</button>
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onClick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				
				
				<div class="col-md-6 row" style="padding-left:10px; padding-right:47px; padding-top:30px;">
											
											
						<div class="input-group" align="left" style="border:0px solid #000000"> 
						
						<label class="control-label-sm" style="padding-top:1%;"   for="daterange"> Trs Date Range :
						<font style="color:#FF0000">*</font></label>
						
						<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
						<input type="text" id="daterange" name="daterange" class="form-control input-sm" placeholder="Date Range"  form="PurchaseOrderPage"
						value="<?php echo $testdaterange;?>" required oninput="this.setCustomValidity('')" style="padding-right:20px; width:10px;"
						 oninvalid="toastr.error('Select Invoice Date Range!','',{'closeButton':'true'});" onkeypress="return false;">
						&nbsp;&nbsp;
						<button type="submit" class="btn btn-primary btn-sm" name="search" form="PurchaseOrderPage" value="search"><i class="fa fa-search">
						</i>Search</button>
						</div>
						
						
				</div>
											
					<form name="PurchaseOrderPageTable" id="PurchaseOrderPageTable" action="PurchaseOrderView.php" method="post" class="form-horizontal" 
					role="form">
				
					<table id="PurchaseOrderTbl" class="table table-striped table-bordered table-hover datatable compact" cellpadding="0" cellspacing="0" width="100%" >
					<thead>
					<tr>
						<th width="9%" id="Viewth" style="text-align:left">Trs Date</th>
						<th width="9%" id="Viewth" style="text-align:left">Trs No</th>
						<th width="9%" id="Viewth" style="text-align:left">Region</th>
						<th width="10%" id="Viewth" style="text-align:left">Territory</th>
						<th width="15%" id="Viewth" style="text-align:left">Headquarter</th>
						<th width="7%" id="Viewth" style="text-align:left">Company</th>
						<th width="10%" id="Viewth" style="text-align:left">Sales Officer</th>
						<th width="10%" id="Viewth" style="text-align:left">Distributor</th>
						<th width="9%" id="Viewth" style="text-align:left">Customer</th>
						<th width="9%" id="Viewth" style="text-align:left">Total Amount</th>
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



<script>

$(document).ready(function() {


var daterange				= document.getElementById('daterange').value.trim();

var RegionApplicable 		= document.getElementById('RegionApplicable').value;
var TerritoryApplicable 	= document.getElementById('TerritoryApplicable').value;
var HeadquarterApplicable 	= document.getElementById('HeadquarterApplicable').value;

var RegionRecID				= document.getElementById('RegionRecID').value.trim();
var TerritoryRecID 			= document.getElementById('TerritoryRecID').value.trim();
var RegionTerritoryHQRecID	= document.getElementById('RegionTerritoryHQRecID').value.trim();

var LogInDesignationRecID	= document.getElementById('LogInDesignationRecID').value.trim();
var LoggedInUser			= document.getElementById('LoggedInUser').value.trim();

var CompanyRecID			= document.getElementById('CompanyRecID').value.trim();

//alert(CompanyRecID);

		 if(RegionApplicable==1)
		 {
			 document.getElementById('RegionTextDiv').style.display= "block";	 
			 var RegionRecID = document.getElementById('RegionRecIDHdn').value.trim();
		 }
		 else
		 {
			document.getElementById('RegionDiv').style.display= "block";
			var RegionRecID = document.getElementById('RegionRecID').value.trim();
		 }
		 
		 if(TerritoryApplicable==1)
		 {
			 document.getElementById('TerritoryTextDiv').style.display= "block";	 
			var TerritoryRecID = document.getElementById('TerritoryRecIDHdn').value.trim();
		 }
		 else
		 {
			document.getElementById('TerritoryDiv').style.display= "block";
		 	var TerritoryRecID = document.getElementById('TerritoryRecID').value.trim();
		 }
		 
		 if(HeadquarterApplicable==1)
		 {
			document.getElementById('HeadquarterTextDiv').style.display= "block";
			var RegionTerritoryHQRecID = document.getElementById('HQRecIDHdn').value.trim();
		 }
		 else
		 {
			document.getElementById('HeadquarterDiv').style.display= "block";
			var RegionTerritoryHQRecID = document.getElementById('RegionTerritoryHQRecID').value.trim();
		 }
		
		


	$('.datatable').DataTable( {
		scrollY:        "362px",
		scrollX:        true,
		scrollCollapse: true,
		destroy:true,
		processing: true,
		"order": false,
		"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
		renderer: 'bootstrap',
		"select": {style: 'single'},
		columns: [
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdright" ,"orderable": false},
					{class: "Viewtd resultstdcenter" ,"orderable": false}
					
				  ],
		ajax:{
				url :"getPurchaseOrder.php", // json datasource
				type: "post",  // method  , by default get
				data:{daterange:daterange,RegionRecID:RegionRecID,TerritoryRecID:TerritoryRecID,RegionTerritoryHQRecID:RegionTerritoryHQRecID,LogInDesignationRecID:LogInDesignationRecID,EmployeeRecID:LoggedInUser,RegionApplicable:RegionApplicable,TerritoryApplicable:TerritoryApplicable,HeadquarterApplicable:HeadquarterApplicable,CompanyRecID:CompanyRecID},
				
				error: function(jxhr){ // error handling
				alert(jxhr.responseText);
					$(".history-grid-error").html("");
					$(".datatable").append('<tbody class="history-grid-error"><tr><th colspan="11" style="text-align:left">No data found in the server</th></tr></tbody>');					 
					$(".datatable_processing").css("display","none");
					
				}
			},
		serverSide: true,
		paging: true,
		"language": { "emptyTable":  "No data available in table" },
		responsive: true	
 	});
});

</script>
<script type="text/javascript" src="../../js/custom/PurchaseOrder.js"></script>