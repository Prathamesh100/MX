<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$TargetRecID		= $_GET['TargetRecID'];
$BtnType			= $_GET['BtnType'];

$ActiveTabValue = 1;
if($TargetTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}
$FinYearRecID='';
$FinYear=date('Y');

$FilCustomerRecID = '';
$ModalCustomerRecID = '';
$valid=0;
$RegionName = $TerritoryName= $RegionTerritoryHQName='';

$PostedDateTime= date('Y-m-d h:i a');
//Check Designation of logged in user and if sales officer, display logged in users region territory HQ in resp DD.
$CheckLoggedInUserDetails = $pdo->prepare("SELECT EmployeeRecID,DesignationRecID,RegionApplicable,TerritoryApplicable,HeadquarterApplicable,
											RegionRecID,TerritoryRecID,RegionTerritoryHQRecID
											FROM user u 
											LEFT JOIN employee e ON e.RecID=u.EmployeeRecID
											LEFT JOIN designation d ON d.RecID=e.DesignationRecID
											WHERE u.RecID=:loggedInUser");
$CheckLoggedInUserDetails->bindValue('loggedInUser',$LoggedInUser);
$CheckLoggedInUserDetails->execute();
$CheckLoggedInUserDetailsDS 	= $CheckLoggedInUserDetails->fetch();
$LogInEmployeeRecID				= $CheckLoggedInUserDetailsDS['EmployeeRecID'];
$LogInDesignationRecID			= $CheckLoggedInUserDetailsDS['DesignationRecID'];
$LogInRegionApplicable			= $CheckLoggedInUserDetailsDS['RegionApplicable'];
$LogInTerritoryApplicable		= $CheckLoggedInUserDetailsDS['TerritoryApplicable'];
$LogInHeadquarterApplicable		= $CheckLoggedInUserDetailsDS['HeadquarterApplicable'];
$LogInRegionRecID				= $CheckLoggedInUserDetailsDS['RegionRecID'];
$LogInTerritoryRecID			= $CheckLoggedInUserDetailsDS['TerritoryRecID'];
$LogInRegionTerritoryHQRecID	= $CheckLoggedInUserDetailsDS['RegionTerritoryHQRecID'];

if($LogInEmployeeRecID==0)//Admin
{
	$LogInDesignationRecID = 0;
}

//Header Details
if($TargetRecID!='')
{
$SelectHeaderDetails = $pdo->prepare("SELECT RegionName,TerritoryName,RegionTerritoryHQName,fy.FinYear,r.RecID as RegionRecID,rt.RecID as TerritoryRecID,rthq.RecID as HeadquarterRecID,
										th.YearRecID
										FROM targetheader th 
										LEFT JOIN region r ON r.RecID=th.RegionRecID
										LEFT JOIN region_territory rt ON rt.RecID=th.TerritoryRecID
										LEFT JOIN region_territory_hq rthq ON rthq.RecID=th.HQRecID
										LEFT JOIN fin_year fy ON fy.RecID=th.YearRecID
										WHERE th.RecID=:TargetRecID");
$SelectHeaderDetails->bindValue('TargetRecID',$TargetRecID);
$SelectHeaderDetails->execute();
$SelectHeaderDetailsDS 	= $SelectHeaderDetails->fetch();
$RegionName				= $SelectHeaderDetailsDS['RegionName'];
$TerritoryName			= $SelectHeaderDetailsDS['TerritoryName'];
$RegionTerritoryHQName	= $SelectHeaderDetailsDS['RegionTerritoryHQName'];
$HdRegionRecID			= $SelectHeaderDetailsDS['RegionRecID'];
$HdTerritoryRecID 		= $SelectHeaderDetailsDS['TerritoryRecID'];
$HdHeadquarterRecID		= $SelectHeaderDetailsDS['HeadquarterRecID'];
$FinYear				= $SelectHeaderDetailsDS['FinYear'];
$FinYearRecID			= $SelectHeaderDetailsDS['YearRecID'];
}
//$MonthName 				= $SelectHeaderDetailsDS['MonthName'];


$RBatchName 	= $RegionName;
$TBatchName 	= $TerritoryName;
$HQBatchName 	= $RegionTerritoryHQName;
//$MBatchName 	= $MonthName;
$YBatchName 	= $FinYear;

//Check if this is the first record of HQ
/*
$CheckIfFirstRecord = $pdo->prepare("SELECT COUNT(*) AS CountOfHQ FROM retail_sale_header
										WHERE SORecID=:LoggedInUser ");
$CheckIfFirstRecord->bindValue('LoggedInUser',$LoggedInUser);
$CheckIfFirstRecord->execute();
$CheckIfFirstRecordDS 	= $CheckIfFirstRecord->fetch();
$CountOfHQ 				= $CheckIfFirstRecordDS['CountOfHQ'];

//Check Products in child
$SelectProductInChildCount = $pdo->prepare("SELECT COUNT(*) AS ProductInChildCount FROM retail_sale_ch 
												WHERE RetailSaleHdRecID=:RetailSaleHdRecID");
$SelectProductInChildCount->bindValue('RetailSaleHdRecID',$RetailSaleRecID);
$SelectProductInChildCount->execute();
$SelectProductInChildCountDS 	= $SelectProductInChildCount->fetch();
$ProductInChildCount 			= $SelectProductInChildCountDS['ProductInChildCount'];

*/




include('../../common/navigationbar.php');
?>
<link href="../../css/jquery.dataTables.min.css" rel="stylesheet">
<link href="../../css/fixedColumns.dataTables.min.css" rel="stylesheet">
<style>

 th, td { white-space: nowrap !important; }
    div.dataTables_wrapper {
        width: 1200px !important;
        margin: 0 auto;
    }
#ChildMainTable {
		width: 100% !important;/*1199 1300 1498*/	
		
	}	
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

.hidden
{
display:none;
}
.popover 
{
min-width: 500px;
}

.i-info
{
width:25px !important;
height:25px !important;
}

.modal-backdrop {
    /* bug fix - no overlay */    
    /*display: none;*/   
}

   .modal-dialog {
  position: absolute;
  top: 1px;
  right: 380px;
  bottom: 0;
  left: -50px;
  z-index: 10040;
  /*overflow: auto;
  overflow-y: auto;*/
 
}
</style>

<link href="../../css/jquery.dataTables.min.css" rel="stylesheet">
<script type="text/javascript">
</script>

<Body style="min-width:500px;">
<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Transaction</li>
	<li class="breadcrumb-item"><a href="../Target/TargetView.php">Target</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-bullseye"></i><strong class="h5"> Target </strong>
				
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
				
				</div>
				
					
				<div class="card-actions">
					<button onClick="window.location='../Target/TargetView.php'"><span class="text-muted"><i class="fa fa-close"></i></span></a></button>
				</div>
			</div>
			
			
			
			<div class="card-block">

									
				<div  class="float-right" style="padding-right:15px; vertical-align:middle; padding-top:3px;">
				<div class="row">
				<!--------------------------------------------------------------------------------------------------------------------------------------------------->
					
				
				<div style="margin-top:4%">
			
					<form name="TargetPageTable" id="TargetPageTable" action="TargetView.php" method="post" class="form-horizontal" role="form" >
				
							<input type="hidden" name="LoggedInUser" id="LoggedInUser" value="<?php echo $LoggedInUser ?>"/>
 									<input type="hidden" name="LogInDesignationRecID" id="LogInDesignationRecID" value="<?php echo $LogInDesignationRecID ?>" />
									<input type="hidden" name="RegionApplicable" id="RegionApplicable" value="<?php echo $RegionApplicable ?>" />
									<input type="hidden" name="TerritoryApplicable" id="TerritoryApplicable" value="<?php echo $TerritoryApplicable ?>" />
									<input type="hidden" name="HeadquarterApplicable" id="HeadquarterApplicable" value="<?php echo $HeadquarterApplicable ?>" />
									
									<input type="hidden" name="LoggedINRegionRecID" id="LoggedINRegionRecID" value="<?php echo $LogInRegionRecID; ?>" />
									<input type="hidden" name="LoggedINTerritoryRecID" id="LoggedINTerritoryRecID" value="<?php echo $LogInTerritoryRecID; ?>" />
									<input type="hidden" name="LoggedINHeadquarterRecID" id="LoggedINHeadquarterRecID" value="<?php echo $LogInRegionTerritoryHQRecID; ?>" />
									<input type="hidden" name="TargetRecID" id="TargetRecID"  value="<?php echo $TargetRecID; ?>" />
									<input type="hidden" name="Edit" id="Edit"  value="<?php echo $Edit; ?>" />
					<input type="hidden" name="ActiveTabValue" id="ActiveTabValue" value="<?php echo $ActiveTabValue;?>" /> 
					
					<div class="modal fade" id="largeModal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
						<div class="modal-dialog modal-lg" role="document" >
							<div class="modal-content" style="min-height:600px; width:1200px">
								<div class="modal-header">
									<h4 class="modal-title">Target</h4>
									
									<button type="button" name="ModalCloseBtn" id="ModalCloseBtn" class="close" data-dismiss="modal" aria-label="Close" onClick="OnModalClose();" >
										<span aria-hidden="true">X</span>
									</button>
								</div>
								<!-------------------------------------Body------------------------------>
								<div class="modal-body">
								<div class="row col-md-12">
												
												<div class="form-group col-sm-2" style="padding-right:0%">
												<label class="control-label-sm" >Year :</label> 
												
												<select class="form-control form-control" name="FinYear" id="FinYear" <?php if($Edit!=''){ ?>  disabled="true" <?php }?> >
												<!--<option value="">SELECT</option>-->
												<?php
												$SelectYearQry = $pdo->prepare("SELECT * FROM fin_year WHERE FinYear>=$FinYear ");
												$SelectYearQry->execute();
												$SelectYearQryDS = $SelectYearQry->fetchAll();
												foreach($SelectYearQryDS as $ttrow)
												{
													$FYRecID			= $ttrow['RecID'];
													$FinYear			= $ttrow['FinYear'];
												?>
													<option value="<?php echo $FYRecID ?>" <?php if($FYRecID==$FinYearRecID){?> selected="selected"<?php }?>><?php echo $FinYear ?></option>
												
												<?php
												}
												?>
												</select>
													<!--<input type="text" class="form-control" id="Year" name="Year" readonly="readonly" value="<?php //echo $FinYear ?>" />-->
												</div>
													
												
												<div class="col-sm-2 " style="padding-right:0%">
												<label class="form-control-label" for="CustomerSegmentRecID">Customer Segment<font style="color:#FF0000">*</font></label>
												<select class="form-control form-control" name="CustomerSegmentRecID" id="CustomerSegmentRecID" required oninvalid="toastr.error('Select Customer Segment!','',{'closeButton':'true'});">
												<option value="">SELECT</option>
												<?php
												$SelectCSQry = $pdo->prepare("SELECT * FROM customer_segment 
																				WHERE RecID!=-1 AND RecID!=4
																				ORDER BY CustomerSegment");
				
												$SelectCSQry->execute();
												$SelectCSQryDS = $SelectCSQry->fetchAll();
												foreach($SelectCSQryDS as $csrow)
												{
													$CSRecID			= $csrow['RecID'];
													$CSCustomerSegment	= $csrow['CustomerSegment'];
												?>
												<option value="<?php echo $CSRecID;?>" ><?php echo $CSCustomerSegment;?></option>
												<?php
												}
												?>
												</select>
												</div>
												
												
												<div class="form-group col-sm-2" style="padding-right:0px;">
												<label class="control-label-sm" >Target Type<font style="color:#FF0000">*</font></label>
												
												<select class="form-control form-control" name="TargetTypeRecID" id="TargetTypeRecID" required 
												oninvalid="toastr.error('Select Target Type!','',{'closeButton':'true'});">
												<option value="">SELECT</option>
												<?php
												$SelectTargetTypeQry = $pdo->prepare("SELECT * FROM target_type ORDER BY TargetType");
												$SelectTargetTypeQry->execute();
												$SelectTargetTypeQryDS = $SelectTargetTypeQry->fetchAll();
												foreach($SelectTargetTypeQryDS as $ttrow)
												{
													$TTRecID			= $ttrow['RecID'];
													$TargetTypeName	= $ttrow['TargetType'];
												?>
												<option value="<?php echo $TTRecID;?>" ><?php echo $TargetTypeName;?></option>
												<?php
												}
													
												?>
												</select>
												</div>
											
												
												<div class="form-group col-md-2" style="padding-right:0%">
												<label class="control-label-sm">SO<font style="color:#FF0000">*</font></label>
												
												<select class="form-control form-control" name="SORecID" id="SORecID" required 
												oninvalid="toastr.error('Select SO !','',{'closeButton':'true'});" <?php if($LogInDesignationRecID!=5) { ?> disabled="disabled" <?php } ?>>
												<option value="">SELECT</option>
												<?php
												$SelectTargetTypeTxt = "SELECT * FROM employee WHERE (DesignationRecID=3 OR DesignationRecID=7 OR DesignationRecID=8 OR DesignationRecID=9) ";
												if($LogInDesignationRecID!=5)
												{
													$SelectTargetTypeTxt.= " AND RecID=:LogInEmployeeRecID ";	
												}
												else
												{
													$SelectTargetTypeTxt.=" AND RegionRecID=:RegionRecID
																						AND (TerritoryRecID=:TerritoryRecID) 
																						AND (RegionTerritoryHQRecID=:HeadquarterRecID)";
												}				
													$SelectTargetTypeTxt.=" ORDER BY RecID";
												$SelectTargetTypeQry = $pdo->prepare($SelectTargetTypeTxt);
												if($LogInDesignationRecID!=5)
												{
													$SelectTargetTypeQry->bindValue('LogInEmployeeRecID',$LogInEmployeeRecID);
												}
												else
												{
													$SelectTargetTypeQry->bindValue('RegionRecID',$HdRegionRecID);
													$SelectTargetTypeQry->bindValue('TerritoryRecID',$HdTerritoryRecID);
													$SelectTargetTypeQry->bindValue('HeadquarterRecID',$HdHeadquarterRecID);
												}
												$SelectTargetTypeQry->execute();
												$SelectTargetTypeQryDS = $SelectTargetTypeQry->fetchAll();
												foreach($SelectTargetTypeQryDS as $ttrow)
												{
													$ERecID			= $ttrow['RecID'];
													$EmployeeName	= $ttrow['EmployeeName'];
												?>
												<option value="<?php echo $ERecID;?>" <?php if($ERecID==$LogInEmployeeRecID){?> selected="selected"<?php }?> ><?php echo $EmployeeName;?></option>
												<?php
												}
													
												?>
												</select>
											</div>
											
											<div class="col-md-1" >
										<label class="control-label-sm">&nbsp;</label>
											<button type="button" class="btn btn-primary " name="modalsearch" id="modalsearch" value="modalsearch" onClick="ModalSearchBtnFunction(0);" >
												<i class="fa fa-search" ></i> Search
											</button>
										</div>
									
											
								</div>
									
									
						
				
									
				
									<div  id="ChildModalTableDiv" name="ChildModalTableDiv" style=" display:none;">
									<font style="color:#FF0000 ; font-style:italic;">Note: Enter Number of Quantities in fields below</font>
									<table id="ChildModalTable" class="table table-responsive dataTable table-bordered stripe hover compact" style="visibility:hidden;" cellpadding="0" cellspacing="0"   >
									<thead>
									
									<tr style="width:100%;">
										<th width="15%" id="Viewth" style="text-align:left;"  rowspan="2">Product Segment &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
										<?php $SelectTargetChildTxt = "	SELECT DISTINCT MonthName,RecID FROM fin_year_month WHERE FinYearRecID=:FinYear ";
										$SelectTargetChildQry = $pdo->prepare($SelectTargetChildTxt);
										$SelectTargetChildQry->bindValue('FinYear',$FYRecID);
										
										$SelectTargetChildQry->execute();
										$SelectTargetChildQryDS = $SelectTargetChildQry->fetchAll();
										$C=1;
										foreach($SelectTargetChildQryDS as $tcrow)
										{
										//	$data['ProductSegment']			= $tcrow['Alias'];	
											$MonthRecID	= $tcrow['RecID'];
											$MonthName	= $tcrow['MonthName'];
							
										
										 echo '<th width="10%" id="Viewth" style="text-align:center;" >'.$MonthName.'</th>'; //style="text-align:left;"
									}
										?>
										<th width="8%" id="Viewth" style="text-align:right;" rowspan="2">Sub Total </br> (Selected Cust. Seg)</th>
										<th width="8%" id="Viewth" style="text-align:right;" rowspan="2">Sub Total <br> (Non Selected Cust. seg.)</th>
										<th width="8%" id="Viewth" style="text-align:right;" rowspan="2">Grand Total</th>
									</tr>
									
									<tr style="width:100%;">
										
										<?php $SelectTargetChildTxt = "	SELECT DISTINCT MonthName,RecID FROM fin_year_month WHERE FinYearRecID=:FinYear ";
										$SelectTargetChildQry = $pdo->prepare($SelectTargetChildTxt);
										$SelectTargetChildQry->bindValue('FinYear',$FYRecID);
										
										$SelectTargetChildQry->execute();
										$SelectTargetChildQryDS = $SelectTargetChildQry->fetchAll();
										$C=1;
										foreach($SelectTargetChildQryDS as $tcrow)
										{
										//	$data['ProductSegment']			= $tcrow['Alias'];	
											$MonthRecID	= $tcrow['RecID'];
											$MonthName	= $tcrow['MonthName'];
							
										
										 echo '<th width="10%" id="Viewth" style="text-align:left;" >&nbsp; QTY &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;   X &nbsp;&nbsp;  Rate &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; = &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Amount &nbsp;&nbsp;</th>'; //style="text-align:left;"
									}
										?>
								
									</tr>
									</thead>
									
									<tbody>
									</tbody>
									</table>
									
									
									
									<br/>
									<!--overall total table-->
									<table id="ChildModalTable3" class="table table-responsive dataTable table-bordered stripe hover compact"  cellpadding="0" cellspacing="0" >
									<thead>
									
									<tr style="width:100%;">
										<th width="8%" id="Viewth" style="text-align:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
										
											<?php $SelectTargetChildTxt = "	SELECT DISTINCT MonthName,RecID FROM fin_year_month WHERE FinYearRecID=:FinYear ";
										$SelectTargetChildQry = $pdo->prepare($SelectTargetChildTxt);
										$SelectTargetChildQry->bindValue('FinYear',$FYRecID);
										
										$SelectTargetChildQry->execute();
										$SelectTargetChildQryDS = $SelectTargetChildQry->fetchAll();
										$C=1;
										foreach($SelectTargetChildQryDS as $tcrow)
										{
										//	$data['ProductSegment']			= $tcrow['Alias'];	
											$MonthRecID	= $tcrow['RecID'];
											$MonthName	= $tcrow['MonthName'];
							
										
										 echo '<th width="7%" id="Viewth" style="text-align:left;" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$MonthName.'&nbsp;&nbsp;</th>'; //style="text-align:left;"
									}
										?>
										<th width="8%" id="Viewth" style="text-align:right;">Grand Total</th>
										
									</tr>
									</thead>
									
									<tbody >
									</tbody>
									</table>
									
									<div class="row col-sm-12">
									<div class="col-sm-11">
									</div>
									<div class="col-sm-1">
									<button type="button" form="TargetPageTable" class="btn btn-primary" name="ModalMainAddBtn" id="ModalMainAddBtn" onClick="AddModalEditedRecordsInChild();" <?php if($Edit==2) { ?> disabled="disabled" <?php }?> >Update</button> &nbsp;&nbsp;
									
									<!--<button type="button" class="btn btn-primary  " name="modalsearch" id="modalsearch" value="modalsearch" onClick="ModalSearchBtnFunction(<?php echo $ActiveTabValue ?>);" >
										 Refresh 
									</button>-->
									
									</div>
									</div>
									
							
							
							</div>
								
								
							
								
									<div  id="ChildModalTable2Div"  style=" display:none;">
									<font style="color:#FF0000 ; font-style:italic;">Note: Enter Values in fields below</font>
									<table id="ChildModalTable2" class="table table-responsive dataTable table-bordered stripe hover compact" style="visibility:hidden;" cellpadding="0" cellspacing="0" >
									<thead>
									
									<tr style="width:100%;">
										<th width="15%" id="Viewth" style="text-align:left;">Product Segment &nbsp;&nbsp;&nbsp;&nbsp;</th>
										
											<?php $SelectTargetChildTxt = "	SELECT DISTINCT MonthName,RecID FROM fin_year_month WHERE FinYearRecID=:FinYear ";
										$SelectTargetChildQry = $pdo->prepare($SelectTargetChildTxt);
										$SelectTargetChildQry->bindValue('FinYear',$FYRecID);
										
										$SelectTargetChildQry->execute();
										$SelectTargetChildQryDS = $SelectTargetChildQry->fetchAll();
										$C=1;
										foreach($SelectTargetChildQryDS as $tcrow)
										{
										//	$data['ProductSegment']			= $tcrow['Alias'];	
											$MonthRecID	= $tcrow['RecID'];
											$MonthName	= $tcrow['MonthName'];
							
										
										 echo '<th width="10%" id="Viewth" style="text-align:left;" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$MonthName.'&nbsp;&nbsp;</th>'; //style="text-align:left;"
									}
										?>
										<th width="8%" id="Viewth" style="text-align:right;">Sub Total (Selected Cust. Seg.)</th>
										<th width="8%" id="Viewth" style="text-align:right;">Sub Total (Non Selected Cust. Seg.)</th>
										<th width="8%" id="Viewth" style="text-align:right;">Grand Total</th>
										
									</tr>
									</thead>
									
									<tbody >
									</tbody>
									</table>
									
									<br/>
									<!--overall total table-->
									<table id="ChildModalTable4" class="table table-responsive dataTable table-bordered stripe hover compact"  cellpadding="0" cellspacing="0" >
									<thead>
									
									<tr style="width:100%;">
										<th width="8%" id="Viewth" style="text-align:left;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</th>
										
											<?php $SelectTargetChildTxt = "	SELECT DISTINCT MonthName,RecID FROM fin_year_month WHERE FinYearRecID=:FinYear ";
										$SelectTargetChildQry = $pdo->prepare($SelectTargetChildTxt);
										$SelectTargetChildQry->bindValue('FinYear',$FYRecID);
										
										$SelectTargetChildQry->execute();
										$SelectTargetChildQryDS = $SelectTargetChildQry->fetchAll();
										$C=1;
										foreach($SelectTargetChildQryDS as $tcrow)
										{
										//	$data['ProductSegment']			= $tcrow['Alias'];	
											$MonthRecID	= $tcrow['RecID'];
											$MonthName	= $tcrow['MonthName'];
							
										
										 echo '<th width="7%" id="Viewth" style="text-align:left;" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'.$MonthName.'&nbsp;&nbsp;</th>'; //style="text-align:left;"
									}
										?>
										<th width="8%" id="Viewth" style="text-align:right;">Grand Total</th>
										
									</tr>
									</thead>
									
									<tbody >
									</tbody>
									</table>
									
									
									<div class="row col-sm-12">
									<div class="col-sm-11">
									</div>
									
									<div class="col-sm-1">
									<button type="button" form="TargetPageTable" class="btn btn-primary" name="ModalMainAddBtn" id="ModalMainAddBtn" onClick="AddModalEditedRecordsInChild();" <?php if($Edit==2) { ?> disabled="disabled" <?php }?> >Update</button> &nbsp;&nbsp;
									<!--<button type="button" class="btn btn-primary " name="modalsearch" id="modalsearch" value="modalsearch" onClick="ModalSearchBtnFunction(<?php echo $ActiveTabValue ?>);" >
										 Refresh
									</button>-->
									</div>
									</div>
									
									
									
									
								</div>	
								
								
								
								
								
									
								
									
								
								
									
									<!-- <button type="button" class="btn btn-primary btn-outline btn-sm" id="Reagenttoggledown"  name="Reagenttoggledown" style="display:none"  onClick="HideShowMachineSummaryTable(1,2)" >Show Target Summary Table &nbsp; <i class="fa fa-chevron-down" title="Show Target Summary table"></i></button>
									 <button type="button" class="btn btn-primary btn-outline btn-sm" id="Reagenttoggleup"  name="Reagenttoggleup"   onClick="HideShowMachineSummaryTable(2,2)" >Hide Target Summary Table &nbsp;<i class="fa fa-chevron-up" title="Hide Target Summary Table"></i></button>
									-->
										
								
								</div>
								<!-------------------------------------Body------------------------------>
								<div class="modal-footer">
									<!--<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>-->
								
									 <!-- -->
								</div>
							</div>
							<!-- /.modal-content -->
						</div>
						<!-- /.modal-dialog -->
					</div>
					
					
					</form>
				</div>
			</div>
			
		</div>
	</div>
</div>
<?php 
include('../../common/footer.php');
?>
<script>
$(function() { 

  $('[data-toggle="tooltip"]').tooltip(); 
   
  $("[data-toggle=popover]").popover({
    html: true,
    content: function() {
      var content = $(this).attr("data-popover-content");
      return $(content).children(".popover-body").html();
    },
    title: function() {
      var title = $(this).attr("data-popover-content");
      return $(title).children(".popover-heading").html();
    }
  });
});

</script>
<script type="text/javascript" src="../../js/custom/TargetChild.js"></script>
<script src="../../js/custom/Common/dataTables.fixedColumns.min.js"></script>