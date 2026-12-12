<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

/*
if($Reports==1)
{
	//have access
}
else
{
	$user->redirect('../Common/ErrorPage.php');
}
*/
$CurrentYear  =date('Y');
$TrsDate 		= date('d/m/Y');
$Error 			= '';

$reportstype = $downloadtype = $daterange = '';

$downloadtype='downloadcsv';
$reportstype='RetailSaleNew';


$current_date3 = date('d-m-Y');
$SearchErr 	= $Serverdate = $ProductSegment = $Distributor = $InvoiceNo =
$Region	= $Territory = $Headquarter = $Terr	= $Head = '-1';
$ProductNameTxt ='';
$NRows 								= 0;

$LogInRegionApplicable				= 0;
$LogInTerritoryApplicable			= 0;
$LogInHeadquarterApplicable 		= 0;
$PONumber='';
$loggedInUser  = $LoggedInUser;




/*---------------------------------------------------------------------------------------------------------------------------------------------*/
//Check if user is specific to region terr hq based on designation
//Check Designation of logged in user and if sales officer, display logged in users region territory HQ in resp DD.
$CheckLoggedInUserDetails = $pdo->prepare("SELECT EmployeeRecID,DesignationRecID,RegionApplicable,TerritoryApplicable,HeadquarterApplicable,
											e.RegionRecID,e.TerritoryRecID,e.RegionTerritoryHQRecID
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

$LogInRegionRecID	= $CheckLoggedInUserDetailsDS['RegionRecID'];
$LogInTerritoryRecID	= $CheckLoggedInUserDetailsDS['TerritoryRecID'];
$LogInRegionTerritoryHQRecID		= $CheckLoggedInUserDetailsDS['RegionTerritoryHQRecID'];

if($LogInEmployeeRecID==0)
{
	$LogInDesignationRecID = $LogInRegionApplicable = $LogInTerritoryApplicable = $LogInHeadquarterApplicable = 0;
}

/*---------------------------------------------------------------------------------------------------------------------------------------------*/


if($LogInRegionApplicable==1)
{
	$RegionRecIDQryTxt ="SELECT E.RegionRecID,RegionName FROM user U
					     LEFT JOIN employee E ON E.RecID = U.EmployeeRecID 
						 LEFT JOIN region R ON R.RecID = E.RegionRecID
						 WHERE U.RecID=:loggedInUser";
	$RegionRecIDQry = $pdo->prepare($RegionRecIDQryTxt);
	$RegionRecIDQry->bindValue('loggedInUser',$loggedInUser);	
	$RegionRecIDQry->execute();
	$RegionRecIDDS = $RegionRecIDQry->fetch(PDO::FETCH_ASSOC);
	$SpecRegionRecID   = $RegionRecIDDS['RegionRecID'];
	$SpecRegionName    = $RegionRecIDDS['RegionName'];
	$Region 		   = $SpecRegionRecID;
	$RegionName 	   = $SpecRegionName;
				
}

if($LogInTerritoryApplicable==1)
{
	$TerritoryRecIDQryTxt ="SELECT E.TerritoryRecID,TerritoryName FROM user U
					     LEFT JOIN employee E ON E.RecID = U.EmployeeRecID 
						 LEFT JOIN region_territory T ON T.RecID = E.TerritoryRecID
						 WHERE U.RecID=:loggedInUser AND E.RegionRecID =:Region";
	$TerritoryRecIDQry = $pdo->prepare($TerritoryRecIDQryTxt);
	$TerritoryRecIDQry->bindValue('loggedInUser',$loggedInUser);
	$TerritoryRecIDQry->bindValue('Region',$Region);	
	$TerritoryRecIDQry->execute();
	$TerritoryRecIDDS = $TerritoryRecIDQry->fetch(PDO::FETCH_ASSOC);
	$SpecTerritoryRecID   = $TerritoryRecIDDS['TerritoryRecID'];
	$SpecTerritoryName   = $TerritoryRecIDDS['TerritoryName'];
	$Territory = $SpecTerritoryRecID;
	$TerritoryName = $SpecTerritoryName;
}

if($LogInHeadquarterApplicable==1)
{
	$HQRecIDQryTxt ="SELECT E.RegionTerritoryHQRecID,RegionTerritoryHQName FROM user U
					     LEFT JOIN employee E ON E.RecID = U.EmployeeRecID 
						 LEFT JOIN region_territory_hq H ON H.RecID = E.RegionTerritoryHQRecID
						 WHERE U.RecID=:loggedInUser AND E.RegionRecID =:Region AND E.TerritoryRecID =:Territory";
	$HQRecIDQry = $pdo->prepare($HQRecIDQryTxt);
	$HQRecIDQry->bindValue('loggedInUser',$loggedInUser);
	$HQRecIDQry->bindValue('Region',$Region);
	$HQRecIDQry->bindValue('Territory',$Territory);	
	$HQRecIDQry->execute();
	$HQRecIDDS = $HQRecIDQry->fetch(PDO::FETCH_ASSOC);
	$SpecHQRecID   = $HQRecIDDS['RegionTerritoryHQRecID'];
	$SpecHQName    = $HQRecIDDS['RegionTerritoryHQName'];
	$Headquarter   = $SpecHQRecID;
	$HeadquarterName = $SpecHQName;
}
/*-------------------------------------------------------------------------------------------------------------------------------------------------*/

//==============================================================================================================



include('../../common/navigationbar.php'); 

$pdo = Database::connect();

?>

<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<!--<li class="breadcrumb-item">MIS</li>-->
	<li class="breadcrumb-item">Reports
	</li>
	<li class="breadcrumb-item active">New</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-line-chart"></i><strong class="h5"> Reports </strong>
				
				<div class="card-actions">
					<button onclick="window.location='../Common/home.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
				
					</button>
				</div>
			</div>
			<div class="card-block" style="min-height:600px">
			<form id="MISNewForm" name="MISNewForm" method="post" action="MISReports.php" enctype="multipart/form-data">
				<!--------------------------------------------------------------------------------------------------------------------------------------------------------->
			
                <input type="hidden" name="LogInDesignationRecID" id="LogInDesignationRecID" value="<?php echo $LogInDesignationRecID; ?>" />
                <input type="hidden" name="LogInRegionApplicable" id="LogInRegionApplicable" value="<?php echo $LogInRegionApplicable; ?>" />
				<input type="hidden" name="LogInTerritoryApplicable" id="LogInTerritoryApplicable" value="<?php echo $LogInTerritoryApplicable; ?>" />
				<input type="hidden" name="LogInHeadquarterApplicable" id="LogInHeadquarterApplicable" value="<?php echo $LogInHeadquarterApplicable; ?>" />
				
				<?php if($Error!='')
				{
				?>
				<div class="alert alert-danger alert-dismissable">
					<a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a><?php echo $Error;?>
				</div>
				<?php 
				}
				?>
				
				
				<br />
				
				
				
				<div class="form-group row">
				<!--------------------------------------------------------------------------------------------------------------------------------------------------------->
				<div class="col-md-3">
					<div class="form-group row">					
						<label class="col-md-4 form-control-label" for="Reports"><strong class="h6">Reports</strong></label>
					</div>
					
					<div class="tab-content">
					
					<!------------------------------------------Retail Sale----------------------------------------->
					<div  id="rsTab" role="tabpanel" style="padding:0px; margin-top:0px;">
					
					
					<?php /*if($RetailSaleReportTAccess==1){*/?>
					<div class="form-group row">					
						<div class="radio radio-info">
							<input type="radio" name="reportstype" id="RetailSaleNew"  value="RetailSaleNew" required <?php if($reportstype=='RetailSaleNew'){?> checked="checked"<?php }?> />
							<label for="RetailSaleNew">Retail Sale </label>
						</div>
					</div>
					<?php //} ?>
					
					<?php if($PurchaseOrderTAccess==1){?>
					<div class="form-group row">					
						<div class="radio radio-info">
							<input type="radio" name="reportstype" id="POData"  value="POData" required <?php if($reportstype=='POData'){?> checked="checked"<?php }?> />
							<label for="POData">Download PO Data </label>
						</div>
					</div>
					<?php } ?>
					
					<?php if($AnnualTargetRAccess==1){?>
					<div class="form-group row">					
						<div class="radio radio-info">
							<input type="radio" name="reportstype" id="Target"  value="Target" required <?php if($reportstype=='Target'){?> checked="checked"<?php }?> />
							<label for="Target">Target Data Entry Report </label>
						</div>
					</div>
					<?php }?>
					
					
					<!--<div class="form-group row">					
						<div class="radio radio-info">
							<input type="radio" name="reportstype" id="CustomerWiseTarget"  value="CustomerWiseTarget" required <?php //if($reportstype=='CustomerWiseTarget'){?> checked="checked"<?php //}?> />
							<label for="CustomerWiseTarget">Customer Wise Target Report </label>
						</div>
					</div>-->
					
					<?php if($AnnualTargetRAccess==1){?>
					<div class="form-group row">					
						<div class="radio radio-info">
							<input type="radio" name="reportstype" id="AnnualTarget"  value="AnnualTarget" required <?php if($reportstype=='AnnualTarget'){?> checked="checked"<?php }?> />
							<label for="AnnualTarget">Annual Target Report </label>
						</div>
					</div>
					<?php  }?>
                        
                        
                        <?php if($BusinessReportRAccess==1){?>
					<div class="form-group row">					
						<div class="radio radio-info">
							<input type="radio" name="reportstype" id="BusinessReport"  value="BusinessReport" required <?php if($reportstype=='BusinessReport'){?> checked="checked"<?php }?> />
							<label for="BusinessReport"> Business Report 1 </label>
						</div>
					</div>
					<?php  }?>
                        
                        <?php if($BusinessReportRAccess==1){?>
					<div class="form-group row">					
						<div class="radio radio-info">
							<input type="radio" name="reportstype" id="BusinessReport2"  value="BusinessReport2" required <?php if($reportstype=='BusinessReport2'){?> checked="checked"<?php }?> />
							<label for="BusinessReport2"> Business Report 2 </label>
						</div>
					</div>
					<?php  }?>
                        
                        <?php if($DailyReportTAccess==1){?><?php /*DR change*/?>
					<div class="form-group row">					
						<div class="radio radio-info">
							<input type="radio" name="reportstype" id="DailyReport"  value="DailyReport" required <?php if($reportstype=='DailyReport'){?> checked="checked"<?php }?> />
							<label for="DailyReport"> Daily Call Report </label>
						</div>
					</div>
					<?php  }?>
                        
                        
                    <?php if($DailyReportTAccess==1){?><?php /*DR change*/?>
					<div class="form-group row">					
						<div class="radio radio-info">
							<input type="radio" name="reportstype" id="DailyReportAttendance"  value="DailyReportAttendance" required <?php if($reportstype=='DailyReportAttendance'){?> checked="checked"<?php }?> />
							<label for="DailyReportAttendance"> DCR Attendance</label>
						</div>
					</div>
					<?php  }?>
                        
                        <?php if($PendingInvoiceRAccess==1) {?>
                    <div class="form-group row">					
						<div class="radio radio-info">
							<input type="radio" name="reportstype" id="pendingstock"  value="pendingstock" required <?php if($reportstype=='pendingstock'){?> checked="checked"<?php }?> />
							<label for="pendingstock"> Pending Invoice </label>
						</div>
					</div>
                        
                        
                        <div class="form-group row">					
						<div class="radio radio-info">
							<input type="radio" name="reportstype" id="pendingsummarystock"  value="pendingsummarystock" required <?php if($reportstype=='pendingsummarystock'){?> checked="checked"<?php }?> />
							<label for="pendingsummarystock"> Detailed Pending Invoice </label>
						</div>
					</div>
					<?php } ?>
                        
                         <div class="form-group row">					
						<div class="radio radio-info">
							<input type="radio" name="reportstype" id="primarysale"  value="primarysale" required <?php if($reportstype=='primarysale'){?> checked="checked"<?php }?> />
							<label for="primarysale"> Primary Sale </label>
						</div>
					</div>
                        
					</div>
					<!------------------------------------------Retail Sale--------------------------------------->
					</div>
				</div>
	
				<!--------------------------------------------------------------------------------------------------------------------------------------------------------->
				
				<div class="col-md-6">
					<div class="form-group row">					
						<label class="col-md-6 form-control-label" for="SelectionCriteria"><strong class="h6">Selection Criteria</strong></label>
					</div>
					
					<div class="form-group row" id="DateRangeHiddenDiv">
						<label class="col-md-4 form-control-label" for="testdaterange"><span id="daterangetype"></span> Date Range <font color="#FF0000">*</font></label>
						<div class="col-md-7">
							<div class="input-group">
								<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
								<input type="text" id="daterange" name="daterange" class="form-control" placeholder="Date Range" value="<?php //echo $daterange;?>" required>
							</div>
						</div>
					</div>
                    
                    <div class="form-group row" id="CalYearHiddenDiv">
						<label class="col-md-4 form-control-label" for="CalYear">Year <font color="#FF0000">*</font></label>
						<div class="col-md-7">
							
							<select name="CalYear" id="CalYear" class="form-control"  />
							<option value="-1">SELECT</option>
							<?php 
							$sql = $pdo->prepare('SELECT RecID,FinYear FROM fin_year ORDER BY FinYear');
							$sql->execute();
							$Result = $sql->fetchAll();
							foreach ($Result as $row)
							{
							$SCalYearRecID=$row['RecID'];
							$SCalYear=$row['FinYear'];
							?>
							<option value="<?php echo $SCalYearRecID;?>"><?php echo $SCalYear;?></option>
							<?php	
							}
							?>
							</select>
							
						</div>
					</div>
					
					<div class="form-group row" id="MonthHiddenDiv">
						<label class="col-md-4 form-control-label" for="MonthFrom">Month : From<font id="MonthFromStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-3">
							
							<select name="MonthFrom" id="MonthFrom" class="form-control"  >
							<option value="-1">SELECT</option>
							
							</select>
							
						</div>
						<label class="col-md-1 form-control-label" for="MonthTo">To<font id="MonthToStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-3">	
							<select name="MonthTo" id="MonthTo" class="form-control"  >
							<option value="-1">SELECT</option>
							
							</select>
							
						</div>
					</div>
                
                    <div class="form-group row" id="SingleMonthHiddenDiv">
						<label class="col-md-4 form-control-label" for="SingleMonth">Month  <font id="SingleMonthStar" color="#FF0000">*</font></label>
						<div class="col-md-7">
							
							<select name="SingleMonth" id="SingleMonth" class="form-control" >
							<option value="-1">SELECT</option>
							</select>
							
						</div>
					</div>
					
					<div class="form-group row" id="PONumberHiddenDiv">
						<label class="col-md-4 form-control-label" for="PONumber">PO Number <font id="TerritoryStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-7">
							<input type="text" class="form-control"  name="PONumber" id="PONumber" value="<?php echo $PONumber;?>" />
						</div>
					</div>
                
                    <div class="form-group row" id="CompanyHiddenDiv">
						<label class="col-md-4 form-control-label" for="CompanyCmb">Company </label>
						<div class="col-md-7">
							
							<select name="CompanyCmb" id="CompanyCmb" class="form-control">
							<option value="">SELECT</option>
							<?php 
							$SelectCompanyQry = $pdo->prepare("SELECT RecID,CompanyName FROM company_unit ORDER BY CompanyName");
							$SelectCompanyQry->execute();
							$SelectCompanyQryDS = $SelectCompanyQry->fetchAll();
							foreach($SelectCompanyQryDS as $comprow)
							{
								$DCompanyRecID	= $comprow['RecID'];
								$CompanyName	= $comprow['CompanyName'];
							?>
							<option value="<?php echo $DCompanyRecID;?>"><?php echo $CompanyName;?></option>
							<?php	
							}
							?>
							</select>
							
						</div>
					</div>
					
					
					<div class="form-group row" id="RegionHiddenDiv">
						<label class="col-md-4 form-control-label" for="RegionCmb">Region <font id="RegionStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-7">
							<?php if($LogInRegionApplicable==1){?>
							<input type="text" class="form-control"  name="Region" id="Region" readonly="readonly" value="<?php echo $SpecRegionName;?>" />
							<input type="hidden" class="form-control"  name="RegionCmb" id="RegionCmb" readonly="readonly" value="<?php echo $Region;?>" onchange="doAjax('getCustTerritory.php', 'region='+getValue('RegionCmb'), 'populatePOBTerritory', 'post', '1');resetValuesPOBHQ();doAjax('getCustHQ.php','RegionRecID='+getValue('RegionCmb')+'&TerritoryRecID='+getValue('TerritoryCmb'),'populatePOBHQ', 'post', '1');populateDistributor();" />
							<?php }else {?> 
							<select name="RegionCmb" id="RegionCmb" class="form-control" onchange="resetValuesPOBTerritory();doAjax('getCustTerritory.php', 'region='+getValue('RegionCmb'), 'populatePOBTerritory', 'post', '1');resetValuesPOBHQ();doAjax('getCustHQ.php','RegionRecID='+getValue('RegionCmb')+'&TerritoryRecID='+getValue('TerritoryCmb'),'populatePOBHQ', 'post', '1');populateDistributor();" />
							<option value="-1">SELECT</option>
							<?php 
							$sql = $pdo->prepare('SELECT RecID,RegionName FROM region ORDER BY RegionName');
							$sql->execute();
							$Result = $sql->fetchAll();
							foreach ($Result as $row)
							{
							$SRegionRecID=$row['RecID'];
							$SRegionName=$row['RegionName'];
							?>
							<option value="<?php echo $SRegionRecID;?>" <?php if($Region==$SRegionRecID){?> selected="selected" <?php } ?>><?php echo $SRegionName;?></option>
							<?php	
							}
							?>
							</select>
							<?php 
							}
							?>
						</div>
					</div>
					
					
					<div class="form-group row" id="TerritoryHiddenDiv">
						<label class="col-md-4 form-control-label" for="TerritoryCmb">Territory <font id="TerritoryStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-7">
							<?php if($LogInTerritoryApplicable==1){?>
							<input type="text" class="form-control"  name="Territory" id="Territory" readonly="readonly" value="<?php echo $SpecTerritoryName;?>" />
							<input type="hidden" class="form-control"  name="TerritoryCmb" id="TerritoryCmb" readonly="readonly" value="<?php echo $Territory;?>" onchange="doAjax('getCustHQ.php','RegionRecID='+getValue('RegionCmb')+'&TerritoryRecID='+getValue('TerritoryCmb'),'populatePOBHQ', 'post', '1');populateDistributor();"  />
							<?php }else {?> 
							<select name="TerritoryCmb" id="TerritoryCmb" class="form-control" onchange="resetValuesPOBHQ();doAjax('getCustHQ.php','RegionRecID='+getValue('RegionCmb')+'&TerritoryRecID='+getValue('TerritoryCmb'),'populatePOBHQ', 'post', '1');populateDistributor();"  >
							<option value="-1">SELECT</option>
							<?php
							$pdo = Database::connect();
							$TerritoryNameQry=$pdo->prepare("SELECT RecID,TerritoryName FROM region_territory WHERE RegionRecID=:Region ORDER BY TerritoryName");
							$TerritoryNameQry->bindValue('Region',$Region); 
							$TerritoryNameQry->execute();
							$Result=$TerritoryNameQry->fetchAll();
							foreach ($Result as $row)
							{
							$STerritoryRecID=$row['RecID'];
							$STerritoryName=$row['TerritoryName'];
							?>
							<option value="<?php echo $STerritoryRecID;?>" <?php if($STerritoryRecID==$Territory){?> selected="selected" <?php } ?>><?php echo $STerritoryName;?></option>
							<?php
							}
							?>
							</select>
							<?php }?>						
						</div>
					</div>
					
					<div class="form-group row" id="HeadquarterHiddenDiv">
						<label class="col-md-4 form-control-label" for="HeadquarterCmb">Headquarter <font id="HQStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-7">
							<?php if($LogInHeadquarterApplicable==1){?>
							<input type="text" name="Headquarter" id="Headquarter" value="<?php echo $SpecHQName;?>" class="form-control" readonly />
							<input type="hidden" class="form-control"  name="HeadquarterCmb" id="HeadquarterCmb" readonly="readonly" value="<?php echo $Headquarter;?>" onchange="populateDistributor();" />
					
							<?php }
							else
							{?>
							<select name="HeadquarterCmb" id="HeadquarterCmb" class="form-control"  onchange="populateDistributor();populateSO();populateCustomer();">
							<option value="-1">SELECT</option>
							<?php 
							$sql='SELECT * FROM region_territory_hq WHERE RegionRecID=:Region AND RegionTerritoryRecID=:Territory ORDER BY RegionTerritoryHQName';
							$DS=$pdo->prepare($sql);
							$DS->bindValue('Region',$Region);
							$DS->bindValue('Territory',$Territory);
							$DS->execute();
							$Data=$DS->fetchAll(PDO::FETCH_ASSOC);
							foreach($Data as $row)
							{
								$SHeadquarterRecID 		= $row['RecID'] ;
								$SRegionTerritoryHQName = $row['RegionTerritoryHQName'];
								
							?>
							<option value="<?php echo $SHeadquarterRecID;?>" <?php if($SHeadquarterRecID==$Headquarter){?> selected="selected" <?php } ?>><?php echo $SRegionTerritoryHQName;?></option>
							<?php
							}
							?>
							</select>
							<?php }?>
						</div>
					</div>
					
					<div class="form-group row" id="DistributorHiddenDiv">
						<label class="col-md-4 form-control-label" for="Distributor">Distributor</label>
						<div class="col-md-7">
							<select name="Distributor" id="Distributor" class="form-control" onchange="populateInvoiceNo();">
							<option value="">SELECT</option>
							<?php
							$pdo = Database::connect();
							
							$sql = "SELECT d.RecID,DistributorCode,DistributorName FROM distributor d
									LEFT JOIN distributor_ch dc ON dc.DistributorRecID=d.RecID 
									WHERE d.RecID!='' AND d.Active=1 ";
							if($LogInRegionApplicable==1)
							{
							$sql.= " AND dc.RegionRecID= :Region";
							}
							
							if($LogInTerritoryApplicable==1)
							{
							$sql.= " AND dc.TerritoryRecID= :Territory";
							}
							
							if($LogInHeadquarterApplicable==1)
							{
							$sql.= " AND dc.HeadquarterRecID= :Headquarter";
							}
							
							$sql.= " ORDER BY d.DistributorName";
							
							$DS=$pdo->prepare($sql);
							if($LogInRegionApplicable==1)
							{
							$DS->bindValue('Region',$Region);
							}
							if($LogInTerritoryApplicable==1)
							{
							$DS->bindValue('Territory',$Territory);
							}
							if($LogInHeadquarterApplicable==1)
							{
							$DS->bindValue('Headquarter',$Headquarter);
							}
							$DS->execute();
							$Data=$DS->fetchAll(PDO::FETCH_ASSOC);
							foreach($Data as $row)
							{
							?>
							<option value="<?php echo $row['RecID'];?>" <?php if($row['RecID']==$Distributor){?> selected="selected"<?php }?>><?php echo $row['DistributorCode'].' - '.$row['DistributorName'];?></option>
							<?php 
							}
							?>
							</select>				
						</div>
					</div>
					
					
					<div class="form-group row" id="InvoiceNoHiddenDiv">
						<label class="col-md-4 form-control-label" for="InvoiceNo">Invoice No</label>
						<div class="col-md-7">
							<select name="InvoiceNo" id="InvoiceNo" class="form-control">
							<option value="">SELECT</option>
							<?php
							$pdo = Database::connect();
							
							$sql = "SELECT DISTINCT rsc.InvoiceNo FROM retail_sale_ch rsc
									LEFT JOIN distributor d ON d.RecID=rsc.DistributorRecID
									LEFT JOIN distributor_ch dc ON dc.DistributorRecID=d.RecID 
									WHERE d.RecID!='' ";
							if($LogInRegionApplicable==1)
							{
							$sql.= " AND dc.RegionRecID= :Region";
							}
							
							if($LogInTerritoryApplicable==1)
							{
							$sql.= " AND dc.TerritoryRecID= :Territory";
							}
							
							if($LogInHeadquarterApplicable==1)
							{
							$sql.= " AND dc.HeadquarterRecID= :Headquarter";
							}
							if($Distributor!='')
							{
							$sql.= " AND rsc.DistributorRecID= :Distributor";
							}

							
							$sql.= " ORDER BY rsc.InvoiceNo";
							
							$DS=$pdo->prepare($sql);
							if($LogInRegionApplicable==1)
							{
							$DS->bindValue('Region',$Region);
							}
							if($LogInTerritoryApplicable==1)
							{
							$DS->bindValue('Territory',$Territory);
							}
							if($LogInHeadquarterApplicable==1)
							{
							$DS->bindValue('Headquarter',$Headquarter);
							}
							if($Distributor!='')
							{
							$DS->bindValue('Distributor',$Distributor);
							}
							
							$DS->execute();
							$Data=$DS->fetchAll(PDO::FETCH_ASSOC);
							foreach($Data as $row)
							{
							?>
							<option value="<?php echo $row['InvoiceNo'];?>" <?php if($row['InvoiceNo']==$InvoiceNo){?> selected="selected"<?php }?>><?php echo $row['InvoiceNo'];?></option>
							<?php 
							}
							?>
							</select>				
						</div>
					</div>
					
					
					<div class="form-group row" id="ProductSegmentHiddenDiv">
						<label class="col-md-4 form-control-label" for="ProductSegment">Product Segment</label>
						<div class="col-md-7">
							<select name="ProductSegment" id="ProductSegment" class="form-control" onchange="populateProduct();">
							<option value="">SELECT</option>
							<?php
							$pdo = Database::connect();
							
							$sql = "SELECT  RecID,ProductSegment FROM productsegment
									WHERE RecID!='' ";
							
							$sql.= " ORDER BY ProductSegment";
							
							$DS=$pdo->prepare($sql);
							
							$DS->execute();
							$Data=$DS->fetchAll(PDO::FETCH_ASSOC);
							foreach($Data as $row)
							{
							?>
							<option value="<?php echo $row['RecID'];?>" <?php if($row['RecID']==$ProductSegment){?> selected="selected"<?php }?>><?php echo $row['ProductSegment'];?></option>
							<?php 
							}
							?>
							</select>				
						</div>
					</div>
					
					
					<div class="form-group row" id="ProductHiddenDiv">
						<label class="col-md-4 form-control-label" for="Product">Product</label>
						<div class="col-md-7">
							<select name="Product" id="Product" class="form-control">
							<option value="">SELECT</option>
							<?php
							$pdo = Database::connect();
							
							$sql = "SELECT  RecID,ProductName FROM product
									WHERE RecID!='' ";
							if($ProductSegment!='')
							{
							$sql.= " AND ProductSegmentRecID= :ProductSegment";
							}
							$sql.= " ORDER BY ProductName";
							
							$DS=$pdo->prepare($sql);
							if($ProductSegment!='')
							{
							$DS->bindValue('ProductSegment',$ProductSegment);
							}
							
							
							$DS->execute();
							$Data=$DS->fetchAll(PDO::FETCH_ASSOC);
							foreach($Data as $row)
							{
							?>
							<option value="<?php echo $row['RecID'];?>" <?php if($row['RecID']==$ProductName){?> selected="selected"<?php }?>><?php echo $row['ProductName'];?></option>
							<?php 
							}
							?>
							</select>				
						</div>
					</div>
					
				<?php /*DR change */?>
                    <div class="form-group row" id="DRRegionHiddenDiv"><!--DR Region-->
						<label class="col-md-4 form-control-label" for="DRRegionCmb"> Region <font id="DRRegionStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-7">
							<?php if($LogInRegionApplicable==1){?>
							<input type="text" class="form-control"  name="DRRegion" id="DRRegion" readonly="readonly" value="<?php echo $SpecRegionName;?>" />
							<input type="hidden" class="form-control"  name="DRRegionCmb" id="DRRegionCmb" readonly="readonly" value="<?php echo $Region; ?>" onchange="doAjax('getCustTerritory.php', 'region='+getValue('DRRegionCmb'), 'populateDRTerritory', 'post', '1');resetValuesDRHQ();doAjax('getCustHQ.php','RegionRecID='+getValue('DRRegionCmb')+'&TerritoryRecID='+getValue('DRTerritoryCmb'),'populateDRHQ', 'post', '1');populateDREmployee();" />
							<?php }else {?> 
							<select name="DRRegionCmb" id="DRRegionCmb" class="form-control" onchange="resetValuesDRTerritory();doAjax('getCustTerritory.php', 'region='+getValue('DRRegionCmb'), 'populateDRTerritory', 'post', '1');resetValuesDRHQ();doAjax('getCustHQ.php','RegionRecID='+getValue('DRRegionCmb')+'&TerritoryRecID='+getValue('DRTerritoryCmb'),'populateDRHQ', 'post', '1');populateDREmployee();" />
							<option value="-1">SELECT</option>
							<?php 
							$sql = $pdo->prepare('SELECT RecID,RegionName FROM region ORDER BY RegionName');
							$sql->execute();
							$Result = $sql->fetchAll();
							foreach ($Result as $row)
							{
							$SRegionRecID=$row['RecID'];
							$SRegionName=$row['RegionName'];
							?>
							<option value="<?php echo $SRegionRecID;?>" <?php if($Region==$SRegionRecID){?> selected="selected" <?php } ?>><?php echo $SRegionName;?></option>
							<?php	
							}
							?>
							</select>
							<?php 
							}
							?>
						</div>
					</div>
        
                    <div class="form-group row" id="DRTerritoryHiddenDiv">
						<label class="col-md-4 form-control-label" for="DRTerritoryCmb">Territory <font id="DRTerritoryStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-7">
							<?php if($LogInTerritoryApplicable==1){?>
							<input type="text" class="form-control"  name="DRTerritory" id="DRTerritory" readonly="readonly" value="<?php echo $SpecTerritoryName;?>" />
							<input type="hidden" class="form-control"  name="DRTerritoryCmb" id="DRTerritoryCmb" readonly="readonly" value="<?php echo $Territory;?>" onchange="doAjax('getCustHQ.php','RegionRecID='+getValue('DRRegionCmb')+'&TerritoryRecID='+getValue('DRTerritoryCmb'),'populateDRHQ', 'post', '1');populateDREmployee();"  />
							<?php }else {?> 
							<select name="DRTerritoryCmb" id="DRTerritoryCmb" class="form-control" onchange="resetValuesDRHQ();doAjax('getCustHQ.php','RegionRecID='+getValue('DRRegionCmb')+'&TerritoryRecID='+getValue('DRTerritoryCmb'),'populateDRHQ', 'post', '1');populateDREmployee();"  >
							<option value="-1">SELECT</option>
							<?php
							$pdo = Database::connect();
							$TerritoryNameQry=$pdo->prepare("SELECT RecID,TerritoryName FROM region_territory WHERE RegionRecID=:Region ORDER BY TerritoryName");
							$TerritoryNameQry->bindValue('Region',$Region); 
							$TerritoryNameQry->execute();
							$Result=$TerritoryNameQry->fetchAll();
							foreach ($Result as $row)
							{
							$STerritoryRecID=$row['RecID'];
							$STerritoryName=$row['TerritoryName'];
							?>
							<option value="<?php echo $STerritoryRecID;?>" <?php if($STerritoryRecID==$Territory){?> selected="selected" <?php } ?>><?php echo $STerritoryName;?></option>
							<?php
							}
							?>
							</select>
							<?php }?>						
						</div>
					</div>
					
					<div class="form-group row" id="DRHeadquarterHiddenDiv">
						<label class="col-md-4 form-control-label" for="DRHeadquarterCmb">Headquarter <font id="DRHQStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-7">
							<?php if($LogInHeadquarterApplicable==1){?>
							<input type="text" name="DRHeadquarter" id="DRHeadquarter" value="<?php echo $SpecHQName;?>" class="form-control" readonly />
							<input type="hidden" class="form-control"  name="DRHeadquarterCmb" id="DRHeadquarterCmb" readonly="readonly" value="<?php echo $Headquarter;?>" onchange="populateDREmployee();" />
					
							<?php }
							else
							{?>
							<select name="DRHeadquarterCmb" id="DRHeadquarterCmb" class="form-control"  onchange="populateDREmployee();">
							<option value="-1">SELECT</option>
							<?php 
							$sql='SELECT * FROM region_territory_hq WHERE RegionRecID=:Region AND RegionTerritoryRecID=:Territory ORDER BY RegionTerritoryHQName';
							$DS=$pdo->prepare($sql);
							$DS->bindValue('Region',$Region);
							$DS->bindValue('Territory',$Territory);
							$DS->execute();
							$Data=$DS->fetchAll(PDO::FETCH_ASSOC);
							foreach($Data as $row)
							{
								$SHeadquarterRecID 		= $row['RecID'] ;
								$SRegionTerritoryHQName = $row['RegionTerritoryHQName'];
								
							?>
							<option value="<?php echo $SHeadquarterRecID;?>" <?php if($SHeadquarterRecID==$Headquarter){?> selected="selected" <?php } ?>><?php echo $SRegionTerritoryHQName;?></option>
							<?php
							}
							?>
							</select>
							<?php }?>
						</div>
					</div>
        
                    <div class="form-group row" id="DREmpHiddenDiv">
						<label class="col-md-4 form-control-label" for="DREmployeeCmb">Employee <font id="DREmpStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-7">
							<select name="DREmployeeCmb" id="DREmployeeCmb" class="form-control">
							<?php if($LogInDesignationRecID!=3 && $LogInDesignationRecID!=7 && $LogInDesignationRecID!=8 && $LogInDesignationRecID!=9)
							{?>
                                <option value="">SELECT</option>
                            <?php }?>
							<?php
							
							$pdo = Database::connect();
							
							$SelectSOTxt="SELECT DISTINCT EmployeeName,d.RecID AS SORecID
																			FROM employee d
																			WHERE Active=1  ";
                                /*AND (d.DesignationRecID=3 OR d.DesignationRecID=7 
																								OR d.DesignationRecID=8 OR d.DesignationRecID=9)*/
							/*if($LogInDesignationRecID!=5)
							{
							$SelectSOTxt.=" AND d.RegionRecID=:RegionRecID
													AND (d.TerritoryRecID=:TerritoryRecID) 
													AND (d.RegionTerritoryHQRecID=:HeadquarterRecID) ";
							}*/
							if($LogInRegionApplicable==1)
							{
							$SelectSOTxt.= " AND d.RegionRecID= :RegionRecID";
							}
							
							if($LogInTerritoryApplicable==1)
							{
							$SelectSOTxt.= " AND d.TerritoryRecID= :TerritoryRecID";
							}
							
							if($LogInHeadquarterApplicable==1)
							{
							$SelectSOTxt.= " AND d.RegionTerritoryHQRecID= :HeadquarterRecID";
							}
							
							if($LogInDesignationRecID==3 || $LogInDesignationRecID==7 || $LogInDesignationRecID==8 || $LogInDesignationRecID==9)
							{
							$SelectSOTxt.=" AND RecID=:LogInEmployeeRecID ";
							}
							
							$SelectSOTxt.=" ORDER BY EmployeeName"; //AND p.MonthRecID=:MonthRecID
							
							$SelectSOQry = $pdo->prepare($SelectSOTxt);
							/*if($LogInDesignationRecID!=5)
							{
								$SelectSOQry->bindValue('RegionRecID',$LogInRegionRecID);
								$SelectSOQry->bindValue('TerritoryRecID',$LogInTerritoryRecID);
								$SelectSOQry->bindValue('HeadquarterRecID',$LogInRegionTerritoryHQRecID);
							}*/
							
							if($LogInRegionApplicable==1)
							{
							$SelectSOQry->bindValue('RegionRecID',$LogInRegionRecID);
							}
							
							if($LogInTerritoryApplicable==1)
							{
							$SelectSOQry->bindValue('TerritoryRecID',$LogInTerritoryRecID);
							}
							
							if($LogInHeadquarterApplicable==1)
							{
							$SelectSOQry->bindValue('HeadquarterRecID',$LogInRegionTerritoryHQRecID);
							}
							
							if($LogInDesignationRecID==3 || $LogInDesignationRecID==7 || $LogInDesignationRecID==8 || $LogInDesignationRecID==9)
							{
							$SelectSOQry->bindValue('LogInEmployeeRecID',$LogInEmployeeRecID);
							}
				
							$SelectSOQry->execute();
							$SelectSOQryDS = $SelectSOQry->fetchAll();
							foreach($SelectSOQryDS as $sorow)
							{
								$SORecID				= $sorow['SORecID'];
								$SOEmployeeName		= $sorow['EmployeeName'];
							?>
							<option value="<?php echo $SORecID;?>" <?php if($SORecID==$LogInEmployeeRecID){?> selected="selected"<?php }?> >
							<?php echo $SOEmployeeName;?>
							</option>
							<?php
							}
							?>
							</select>				
						</div>
					</div>
        
                    <div class="form-group row" id="DRTypeHiddenDiv">
						<label class="col-md-4 form-control-label" for="DRType">DR Type <font color="#FF0000"></font></label>
						<div class="col-md-7">
							
							<select name="DRType" id="DRType" class="form-control"  >
							<option value="-1">SELECT</option>
							<?php 
							$SelectDRTypeQry = $pdo->prepare("SELECT * FROM dr_type ORDER BY DRType");
							$SelectDRTypeQry->execute();
							$SelectDRTypeQryDS = $SelectDRTypeQry->fetchAll();
							foreach($SelectDRTypeQryDS as $tyrow)
							{
								$DRTypeRecID	= $tyrow['RecID'];
								$DRTypeName			= $tyrow['DRType'];
							?>
							<option value="<?php echo $DRTypeRecID;?>"><?php echo $DRTypeName;?></option>
							<?php	
							}
							?>
							</select>
							
						</div>
					</div>
                <?php /*DR change*/?>
					
					<div class="form-group row" id="SOHiddenDiv">
						<label class="col-md-4 form-control-label" for="SO">SO <font id="SOStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-7">
							<select name="SO" id="SO" class="form-control">
							<?php if($LogInDesignationRecID!=3 && $LogInDesignationRecID!=7 && $LogInDesignationRecID!=8 && $LogInDesignationRecID!=9)
							{?>
                                <option value="">SELECT</option>
                            <?php }?>
							<?php
							
							$pdo = Database::connect();
							
							$SelectSOTxt="SELECT DISTINCT EmployeeName,d.RecID AS SORecID
																			FROM employee d
																			WHERE Active=1 AND (d.DesignationRecID=3 OR d.DesignationRecID=7 
																								OR d.DesignationRecID=8 OR d.DesignationRecID=9) ";
							/*if($LogInDesignationRecID!=5)
							{
							$SelectSOTxt.=" AND d.RegionRecID=:RegionRecID
													AND (d.TerritoryRecID=:TerritoryRecID) 
													AND (d.RegionTerritoryHQRecID=:HeadquarterRecID) ";
							}*/
							if($LogInRegionApplicable==1)
							{
							$SelectSOTxt.= " AND d.RegionRecID= :RegionRecID";
							}
							
							if($LogInTerritoryApplicable==1)
							{
							$SelectSOTxt.= " AND d.TerritoryRecID= :TerritoryRecID";
							}
							
							if($LogInHeadquarterApplicable==1)
							{
							$SelectSOTxt.= " AND d.RegionTerritoryHQRecID= :HeadquarterRecID";
							}
							
							if($LogInDesignationRecID==3 || $LogInDesignationRecID==7 || $LogInDesignationRecID==8 || $LogInDesignationRecID==9)
							{
							$SelectSOTxt.=" AND RecID=:LogInEmployeeRecID ";
							}
							
							$SelectSOTxt.=" ORDER BY EmployeeName"; //AND p.MonthRecID=:MonthRecID
							
							$SelectSOQry = $pdo->prepare($SelectSOTxt);
							/*if($LogInDesignationRecID!=5)
							{
								$SelectSOQry->bindValue('RegionRecID',$LogInRegionRecID);
								$SelectSOQry->bindValue('TerritoryRecID',$LogInTerritoryRecID);
								$SelectSOQry->bindValue('HeadquarterRecID',$LogInRegionTerritoryHQRecID);
							}*/
							
							if($LogInRegionApplicable==1)
							{
							$SelectSOQry->bindValue('RegionRecID',$LogInRegionRecID);
							}
							
							if($LogInTerritoryApplicable==1)
							{
							$SelectSOQry->bindValue('TerritoryRecID',$LogInTerritoryRecID);
							}
							
							if($LogInHeadquarterApplicable==1)
							{
							$SelectSOQry->bindValue('HeadquarterRecID',$LogInRegionTerritoryHQRecID);
							}
							
							if($LogInDesignationRecID==3 || $LogInDesignationRecID==7 || $LogInDesignationRecID==8 || $LogInDesignationRecID==9)
							{
							$SelectSOQry->bindValue('LogInEmployeeRecID',$LogInEmployeeRecID);
							}
				
							$SelectSOQry->execute();
							$SelectSOQryDS = $SelectSOQry->fetchAll();
							foreach($SelectSOQryDS as $sorow)
							{
								$SORecID				= $sorow['SORecID'];
								$SOEmployeeName		= $sorow['EmployeeName'];
							?>
							<option value="<?php echo $SORecID;?>" <?php if($SORecID==$LogInEmployeeRecID){?> selected="selected"<?php }?> >
							<?php echo $SOEmployeeName;?>
							</option>
							<?php
							}
							?>
							</select>				
						</div>
					</div>
        
                    
					
					
					<div class="form-group row" id="TargetYearHiddenDiv">
						<label class="col-md-4 form-control-label" for="TargetYear">Year <font color="#FF0000">*</font></label>
						<div class="col-md-7">
							
							<select name="TargetYear" id="TargetYear" class="form-control"  />
							<option value="-1">SELECT</option>
							<?php 
							$SelectTargetYearQry = $pdo->prepare("SELECT * FROM fin_year WHERE FinYear>=$CurrentYear ");
							$SelectTargetYearQry->execute();
							$SelectTargetYearQryDS = $SelectTargetYearQry->fetchAll();
							foreach($SelectTargetYearQryDS as $tyrow)
							{
								$TargetYearRecID	= $tyrow['RecID'];
								$TargetYear			= $tyrow['FinYear'];
							?>
							<option value="<?php echo $TargetYearRecID;?>"><?php echo $TargetYear;?></option>
							<?php	
							}
							?>
							</select>
							
						</div>
					</div>
					
					
					
					<div class="form-group row" id="TargetMonthHiddenDiv">
						<label class="col-md-4 form-control-label" for="TargetMonthFrom">Month : From<font id="TargetMonthFromStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-3">
							
							<select name="TargetMonthFrom" id="TargetMonthFrom" class="form-control"  />
							<option value="-1">SELECT</option>
							
							</select>
							
						</div>
						<label class="col-md-1 form-control-label" for="TargetMonthTo">To<font id="TargetMonthToStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-3">	
							<select name="TargetMonthTo" id="TargetMonthTo" class="form-control"  />
							<option value="-1">SELECT</option>
							
							</select>
							
						</div>
					</div>
					
					<div class="form-group row" id="CustomerSegmentHiddenDiv">
						<label class="col-md-4 form-control-label" for="CustomerSegment">Customer Segment <font color="#FF0000">*</font></label> <!---->
						<div class="col-md-7">
							<select name="CustomerSegment" id="CustomerSegment" class="form-control">
							<option value="-1">SELECT</option>
							<?php
							$pdo = Database::connect();
							
							$SelectCustomerSegmentTxt="SELECT DISTINCT CustomerSegment,RecID AS CSRecID
														FROM customer_segment ";
							
							$SelectCustomerSegmentQry = $pdo->prepare($SelectCustomerSegmentTxt);
							$SelectCustomerSegmentQry->execute();
							$SelectCustomerSegmentQryDS = $SelectCustomerSegmentQry->fetchAll();
							foreach($SelectCustomerSegmentQryDS as $csrow)
							{
								$CSRecID				= $csrow['CSRecID'];
								$CSCustomerSegment		= $csrow['CustomerSegment'];
							?>
							<option value="<?php echo $CSRecID;?>" >
							<?php echo $CSCustomerSegment;?>
							</option>
							<?php
							}
							?>
							</select>				
						</div>
					</div>
					
					
					
					<div class="form-group row" id="CustomerHiddenDiv">
						<label class="col-md-4 form-control-label" for="Customer">Customer <font id="CustomerStar" color="#FF0000" style="display:none">*</font></label>
						<div class="col-md-7">
							<select name="Customer" id="Customer" class="form-control">
							<option value="">SELECT</option>
							<?php
							$pdo = Database::connect();
							
							$SelectCustomerTxt="SELECT DISTINCT CustomerName,d.RecID AS CRecID
												FROM customer d
												WHERE Active=1 ";
							/*if($LogInDesignationRecID!=5)
							{
							$SelectModalDistributorTxt.=" AND d.RegionRecID=:RegionRecID
													AND (d.TerritoryRecID=:TerritoryRecID) 
													AND (d.RegionTerritoryHQRecID=:HeadquarterRecID)";
							}*/
							if($LogInRegionApplicable==1)
							{
							$SelectCustomerTxt.= " AND d.RegionRecID= :RegionRecID";
							}
							
							if($LogInTerritoryApplicable==1)
							{
							$SelectCustomerTxt.= " AND d.TerritoryRecID= :TerritoryRecID";
							}
							
							if($LogInHeadquarterApplicable==1)
							{
							$SelectCustomerTxt.= " AND d.RegionTerritoryHQRecID= :HeadquarterRecID";
							}
							$SelectCustomerTxt.=" ORDER BY CustomerName"; //AND p.MonthRecID=:MonthRecID
							
							$SelectCustomerQry = $pdo->prepare($SelectCustomerTxt);
							/*if($LogInDesignationRecID!=5)
							{
								$SelectModalDistributorQry->bindValue('RegionRecID',$LogInRegionRecID);
								$SelectModalDistributorQry->bindValue('TerritoryRecID',$LogInTerritoryRecID);
								$SelectModalDistributorQry->bindValue('HeadquarterRecID',$LogInRegionTerritoryHQRecID);
							}*/
							
							if($LogInRegionApplicable==1)
							{
							$SelectCustomerQry->bindValue('RegionRecID',$LogInRegionRecID);
							}
							
							if($LogInTerritoryApplicable==1)
							{
							$SelectCustomerQry->bindValue('TerritoryRecID',$LogInTerritoryRecID);
							}
							
							if($LogInHeadquarterApplicable==1)
							{
							$SelectCustomerQry->bindValue('HeadquarterRecID',$LogInRegionTerritoryHQRecID);
							}
							
						//	$SelectModalDistributorQry->bindValue('MonthRecID',$MonthRecID);
							$SelectCustomerQry->execute();
							$SelectCustomerQryDS = $SelectCustomerQry->fetchAll();
							foreach($SelectCustomerQryDS as $mdrow)
							{
								$MDRecID				= $mdrow['CRecID'];
								$MDCustomerName		= $mdrow['CustomerName'];
							?>
							<option value="<?php echo $MDRecID;?>" >
							<?php echo $MDCustomerName;?>
							</option>
							<?php
							}
							?>
							</select>				
						</div>
					</div>
					
					
					<div class="form-group row" id="TargetTypeHiddenDiv">
						<label class="col-md-4 form-control-label" for="TargetType">Target Type <font color="#FF0000">*</font></label>
						<div class="col-md-7">
							
							<select name="TargetType" id="TargetType" class="form-control"  />
							<option value="-1">SELECT</option>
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
					</div>


                
					
					
				</div>
				
				<!--------------------------------------------------------------------------------------------------------------------------------------------------------->
				
				<div class="col-md-3">
					<div class="form-group">					
						<label class="col-md-4 form-control-label" for="Output"><strong class="h6">Output</strong></label>
					</div>
                    
                    <div class="form-group">					
						<div class="radio radio-info">
							<input type="radio" name="downloadtype" id="view" value="view" required <?php if($downloadtype=='view'){?> checked="checked"<?php }?> />
							<label for="view">View</label>
						</div>
					</div>

					<div class="form-group">					
						<div class="radio radio-info">
							<input type="radio" name="downloadtype" id="downloadpdf" value="downloadpdf" required <?php if($downloadtype=='downloadpdf'){?> checked="checked"<?php }?> />
							<label for="downloadpdf">Download PDF</label>
						</div>
					</div>
					
					<div class="form-group">					
						<div class="radio radio-info">
							<input type="radio" name="downloadtype" id="downloadcsv"  value="downloadcsv" required <?php if($downloadtype=='downloadcsv'){?> checked="checked"<?php }?> />
							<label for="downloadcsv">Download Excel</label>
						</div>
					</div>
				</div>
				
				<!--------------------------------------------------------------------------------------------------------------------------------------------------------->
				</div>
				
				<div>
					<button type="button" class="btn btn-primary" name="GenerateReport" id="GenerateReport" value="GenerateReport" onclick="GenerateReportFunction();"><i class="fa fa-check"></i> OK</button>
				</div>
			</form>
			</div>
		</div>
	</div>
</div>
<?php 
include('../../common/footer.php');
?>

<script src="../../js/custom/MIS1.6.js"></script>