<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($RetailSaleTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}
$CurrentYear=date("Y");
$ModalCustomerRecID = '';
$ErrorRetain = '';
$Month = $RegionRecID= $TerritoryRecID = $RegionTerritoryHQRecID = '';
$FinYear=date('Y');
$RegionApplicable		= $TerritoryApplicable	= $HeadquarterApplicable	= $DesignationRecID= 0;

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
$SelectDocIndexDetailNewDS		= $SelectDocIndexDetailNew->fetch();
$DesignationRecID		= $SelectDocIndexDetailNewDS['DesignationRecID'];
$Designation			= $SelectDocIndexDetailNewDS['Designation'];
$RegionApplicable		= $SelectDocIndexDetailNewDS['RegionApplicable'];
$TerritoryApplicable	= $SelectDocIndexDetailNewDS['TerritoryApplicable'];
$HeadquarterApplicable	= $SelectDocIndexDetailNewDS['HeadquarterApplicable'];
$TerritoryName			= $SelectDocIndexDetailNewDS['TerritoryName'];
$RegionTerritoryHQName	= $SelectDocIndexDetailNewDS['RegionTerritoryHQName'];
$RegionRecID			= $SelectDocIndexDetailNewDS['RegionRecID'];
$TerritoryRecID			= $SelectDocIndexDetailNewDS['TerritoryRecID'];
$HeadquarterRecID		= $SelectDocIndexDetailNewDS['RegionTerritoryHQRecID'];
$EmployeeName			= $SelectDocIndexDetailNewDS['EmployeeName'];
$EmployeeRecID			= $SelectDocIndexDetailNewDS['EmployeeRecID'];
$RegionName				= $SelectDocIndexDetailNewDS['RegionName'];


$SelectRTxt1	= "SELECT fym.MonthName,fy.FinYear,R.RegionName,rt.TerritoryName,rthq.RegionTerritoryHQName
					FROM retail_sale_header rsh
					LEFT JOIN fin_year_month fym ON fym.RecID=rsh.FinYearMonthRecID
					LEFT JOIN fin_year fy ON fy.RecID=fym.FinYearRecID
					LEFT JOIN region R ON R.RecID=rsh.RegionRecID
					LEFT JOIN region_territory rt ON rt.RecID=rsh.TerritoryRecID
					LEFT JOIN region_territory_hq rthq ON rthq.RecID=rsh.HeadquarterRecID
					LEFT JOIN employee e ON e.RecID=rsh.AddedByUserRecID
					LEFT JOIN designation d ON d.RecID= e.DesignationRecID
					WHERE e.RecID=$LoggedInUser ";




$OpenRec = 0;
if(($DesignationRecID==3 || $DesignationRecID==7 || $DesignationRecID==8 || $DesignationRecID==9) && $HeadquarterApplicable==1)
{
	$CheckOpenTrsFrLogInHQ = $pdo->prepare("SELECT COUNT(*) AS OpenRec
												FROM targetheader rsh
												LEFT JOIN fin_year fy ON fy.RecID=rsh.YearRecID
												WHERE rsh.RegionRecID=:RegionRecID
												AND rsh.TerritoryRecID=:TerritoryRecID
												AND rsh.HQRecID=:HeadquarterRecID AND fy.FinYear=:CurrentYear ");
	/*										
	$CheckOpenTrsFrLogInHQ = $pdo->prepare("SELECT COUNT(*) AS OpenRec
												FROM targetheader rswc
												WHERE SORecID=:LoggedInUser
												AND Post=0");
	$CheckOpenTrsFrLogInHQ->bindValue('LoggedInUser',$LoggedInUser);
	*/	
	$CheckOpenTrsFrLogInHQ->bindValue('RegionRecID',$RegionRecID);
	$CheckOpenTrsFrLogInHQ->bindValue('TerritoryRecID',$TerritoryRecID);
	$CheckOpenTrsFrLogInHQ->bindValue('HeadquarterRecID',$HeadquarterRecID);
	$CheckOpenTrsFrLogInHQ->bindValue('CurrentYear',$CurrentYear);
	$CheckOpenTrsFrLogInHQ->execute();
	$CheckOpenTrsFrLogInHQDS 	= $CheckOpenTrsFrLogInHQ->fetch();
	$OpenRec 					= $CheckOpenTrsFrLogInHQDS['OpenRec'];
}
/*
$OpenRec3 = 0;
if($DesignationRecID==2)
{
									
	$CheckOpenTrsFrLogInHQ = $pdo->prepare("SELECT COUNT(*) AS OpenRec
												FROM retail_sale_header rswc
												WHERE SORecID=:LoggedInUser
												AND Post=0");
	$CheckOpenTrsFrLogInHQ->bindValue('LoggedInUser',$LoggedInUser);
	$CheckOpenTrsFrLogInHQ->execute();
	$CheckOpenTrsFrLogInHQDS 	= $CheckOpenTrsFrLogInHQ->fetch();
	$OpenRec3 					= $CheckOpenTrsFrLogInHQDS['OpenRec'];
}*/

$OpenRec2=0;

if($RegionApplicable==0 && $TerritoryApplicable==0 && $HeadquarterApplicable==0)
{
									
	$CheckOpenTrsFrLogInHQ = $pdo->prepare("SELECT COUNT(*) AS OpenRec
												FROM targetheader rswc ");
	$CheckOpenTrsFrLogInHQ->execute();
	$CheckOpenTrsFrLogInHQDS 	= $CheckOpenTrsFrLogInHQ->fetch();
	$OpenRec2 					= $CheckOpenTrsFrLogInHQDS['OpenRec'];
}



if(isset($_POST['search']))
{
	//$Month		 			= trim($_POST['Month']);
	$RegionRecID 			= trim($_POST['RegionRecID']);
	$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
	$HeadquarterRecID    	= trim($_POST['RegionTerritoryHQRecID']);
}
$valid=true;
/*
if(isset($_POST['ModalMainAddBtn']))

{

	   if(isset($_POST['MainChild']))
		{
			$selectedRecordRecID=$_POST['MainChild'];
			
			
			foreach($selectedRecordRecID as $key=>$obj)
			{
				
				if(isset($obj['MainAmountVal']))
				{
				$Updated_Target	   =  ($obj['MainAmountVal']); 
				
					if($valid==true)
					{
							$UPDATEQry = $pdo->prepare("UPDATE target_child SET TargetAmount=:Updated_Target WHERE RecID = :key");
							
							$UPDATEQry->execute(array(':Updated_Target'=>$Updated_Target,':key'=>$key));
					}

				}
			}
		}
}
*/




include('../../common/navigationbar.php');
?>

<style>
th, td { white-space: nowrap !important; }
    div.dataTables_wrapper {
        width: 1200px !important;
        margin: 0 auto;
    }
	
	#ChildModalTable {
		width: 3300px !important;/*3400*/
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

.Viewth
{
padding-bottom:2px;
padding-top:2px;
padding-right:4px;
padding-left:4px;
}
   .modal-dialog {
  position: absolute;
  top: 10px;
  right: 480px;
  bottom: 0;
  left: 0px;
  z-index: 10040;
  /*overflow: auto;
  overflow-y: auto;*/
 
}
  th, td { white-space: nowrap !important;
  padding:0px; }
  tr.scaffolding, .scaffolding td {
    border:none;
    padding-top:0;
    padding-bottom:0;
    height:0;
    margin-top:0;
    margin-bottom:0;
    visibility:hidden;
}
</style>
<link href="../../css/jquery.dataTables.min.css" rel="stylesheet">
<link href="../../css/fixedColumns.dataTables.min.css" rel="stylesheet">

<script type="text/javascript">
</script>
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Transaction</li>
	<li class="breadcrumb-item">Target</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-bullseye "></i><strong class="h5">Target</strong>
				
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
					
						<!--<button type="submit"  name="postBtn" id="postBtn" <?php //if($OpenRec2>0){?>class="btn btn-outline-danger btn-sm" <?php //}else{?> class="btn btn-outline-secondary btn-sm" disabled="disabled" <?php //}?> 
						onclick="location.href='RetailSaleViewPost.php'";  ><i class="fa fa-lock">&nbsp;Month Close</i></button>-->
						&nbsp;&nbsp;
						<div class="input-group-btn">
							<div class="btn-group" role="group"> 
								<div class="dropdown dropdown-sm" id="Dropdowndiv" >
									<form name="TargetPage" id="TargetPage" action="TargetView.php" method="post" class="form-horizontal" 
									role="form">
									<input type="hidden" name="LoggedInUser" id="LoggedInUser" value="<?php echo $LoggedInUser ?>"/>
 									<input type="hidden" name="LogInDesignationRecID" id="LogInDesignationRecID" value="<?php echo $DesignationRecID ?>" />
									<input type="hidden" name="RegionApplicable" id="RegionApplicable" value="<?php echo $RegionApplicable ?>" />
									<input type="hidden" name="TerritoryApplicable" id="TerritoryApplicable" value="<?php echo $TerritoryApplicable ?>" />
									<input type="hidden" name="HeadquarterApplicable" id="HeadquarterApplicable" value="<?php echo $HeadquarterApplicable ?>" />
									
									<input type="hidden" name="LoggedINRegionRecID" id="LoggedINRegionRecID" value="<?php echo $RegionRecID; ?>" />
									<input type="hidden" name="LoggedINTerritoryRecID" id="LoggedINTerritoryRecID" value="<?php echo $TerritoryRecID; ?>" />
									<input type="hidden" name="LoggedINHeadquarterRecID" id="LoggedINHeadquarterRecID" value="<?php echo $HeadquarterRecID; ?>" />
									<input type="hidden" name="HeaderRecID" id="HeaderRecID"  />
									
									
									
										
										
										<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
											<i class="fa fa-filter "></i>&nbsp; Filter
										</button>		
										<div class="dropdown-menu dropdown-menu-right" style="width:230px;">
											<div class="row">
											

											
												<div class="col-md-6" style="padding-left:40px;">
												
													<!--<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="Month"> Month :</label>
													<select id="Month" name="Month" class="form-control form-control-sm" style="width:175px;"  >
													<option value="">SELECT</option>
													   <?php 
													 /*  $pdo = Database::connect();
														$MonthQry=$pdo->prepare("SELECT fym.RecID,fym.MonthName,fy.FinYear FROM fin_year_month fym
																				LEFT JOIN fin_year fy ON fy.RecID=fym.FinYearRecID
																				WHERE fym.RecID!=-1"); 
														$MonthQry->execute();
														$Result=$MonthQry->fetchAll();
														foreach ($Result as $row)
														{
															$SMonthRecID=$row['RecID'];
															$MonthName=$row['MonthName'];
															$FinYear=$row['FinYear'];
															
														?>			
														<option value="<?php echo $SMonthRecID;?>" <?php if($SMonthRecID==$Month) {?> selected="selected"<?php }?> ><?php echo $FinYear.'-'.$MonthName ?></option>
														<?php	
														}
														*/ ?>
													</select>
													</div>-->
													
													
													<div class="form-group" id="RegionDiv" align="left" style="border:0px solid #000000; ">
													<label class="control-label-sm" for="RegionRecID"> Region :</label>
													<select class="form-control form-control-sm" name="RegionRecID" id="RegionRecID" style="width:175px;" 
													oninput="RegionChange(getValueById('RegionRecID',''),'1','1');">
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
														<input type="text" class="form-control form-control" id="RegionText" name="RegionText" style="width:175px;" 
														placeholder="Region"  readonly="readonly" value="<?php echo $RegionName;?>"
														 >	
													</div>
													
													<div class="form-group" id="TerritoryDiv" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="TerritoryRecID"> Territory :</label>
													<select class="form-control form-control-sm" name="TerritoryRecID" id="TerritoryRecID" style="width:175px;" oninput="TerritoryChange(getValueById('RegionRecID',''),getValueById('TerritoryRecID',''),'1','1');">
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
														placeholder="Territory" readonly="readonly" value="<?php echo $TerritoryName;?>"
														 >	
													</div>
													
													<div class="form-group" id="HeadquarterDiv" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="RegionTerritoryHQRecID"> Headquarter :</label>
													<select class="form-control form-control-sm" name="RegionTerritoryHQRecID" id="RegionTerritoryHQRecID" 
													style="width:175px;" >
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
													<option value="<?php echo $HRecID;?>" <?php if($HRecID==$HeadquarterRecID){?> selected="selected"<?php }?>><?php echo $HRegionTerritoryHQName;?></option>
													<?php
													}
													?>
													</select>
													</div>
													
													<div class="form-group" id="HeadquarterTextDiv"  style="display:none">
													<label class="control-label-sm" for="HeadquarterTextDiv"> Headquarter :</label>
														<input type="text" class="form-control form-control" id="HeadquarterText" name="HeadquarterText" style="width:175px;" 
														placeholder="Headquarter" readonly="readonly" value="<?php echo $RegionTerritoryHQName;?>"
														 >	
													</div>
													
													
													<div class="form-group">
														<button type="submit" class="btn btn-primary btn-sm" name="search" value="search"><i class="fa fa-search">
														</i>Search</button>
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
						<?php
						if(($DesignationRecID==3 || $DesignationRecID==7 || $DesignationRecID==8 || $DesignationRecID==9) ) //&& $OpenRec<=0
						{
						?>
						<button type="button" class="btn btn-success btn-sm" name="NewBtn" id="NewBtn"  onClick="location.href='TargetChild.php?TargetRecID=&Edit=&BtnType=New'" >
						<i class="fa fa-plus"></i>&nbsp; New</button> <!--TargetCheckRouting.php?TargetRecID=&Edit=&BtnType=New--> <!--TargetChild.php?TargetRecID=2&Edit=1&BtnType=New-->
						<?php }?>
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onClick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				
				
				
											
					<form name="TargetPageTable" id="TargetPageTable" action="TargetView.php" method="post" class="form-horizontal" 
					role="form">
				
					<table id="TargetViewTable" class="table table-striped table-bordered table-hover datatable compact" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						<th width="10%" id="Viewth" style="text-align:left">Year</th>
						<th width="10%" id="Viewth" style="text-align:left">Region</th>
						<th width="15%" id="Viewth" style="text-align:left">Territory</th>
						<th width="15%" id="Viewth" style="text-align:left">Headquarter</th>
						<th width="15%" id="Viewth" style="text-align:center">Action</th>
					</tr>
					</thead>
					
					<tbody>
					</tbody>
					</table>
					
					
					
					<div class="modal fade" id="largeModalx" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
						<div class="modal-dialog modal-lg" role="document" >
							<div class="modal-content" style="min-height:600px; width:1350px">
								<div class="modal-header">
									<h4 class="modal-title">Target</h4>
									<button type="button" name="ModalCloseBtn" id="ModalCloseBtn" class="close" data-dismiss="modal" aria-label="Close" onClick="OnModalClose();" >
										<span aria-hidden="true">X</span>
									</button>
								</div>
								<!-------------------------------------Body------------------------------>
								<div class="modal-body">
									<div class="row">
									<div class="form-group col-md-2" style="padding-right:0%">
									<label class="control-label-sm" >Year :</label> 
									</div>
									<div class="form-group col-md-2">
									<input type="text" class="form-control" id="Year" name="Year" readonly="readonly" value="<?php echo $FinYear ?>" />
									</div>
										<div class="col-md-8">
											<div class="row">
												<!--<div class="col-md-2" style="padding-right:0%">
													<div class="form-group checkbox checkbox-info checkbox-square">
														<input type="checkbox" name="ModalCustomerChk" id="ModalCustomerChk" <?php //if($ModalCustomerRecID!=''){?> checked="checked"<?php //}?> />
														<label class="control-label-sm" for="ModalCustomerChk">Customer<font style="color:#FF0000">*</font></label>
													</div>
												</div>-->
												<div class="form-group col-md-2" style="padding-right:0%">
												<label class="control-label-sm">Customer<font style="color:#FF0000">*</font></label>
												</div>
												<div class="col-md-4">
											
											
													<select class="form-control" name="ModalCustomerRecID" id="ModalCustomerRecID" required 
													oninvalid="toastr.error('Select Customer!','',{'closeButton':'true'});" >
													<option value="">SELECT</option>
													<?php
													$SelectModalDistributorTxt="SELECT DISTINCT CustomerName,d.RecID AS CRecID
																			FROM customer d
																			WHERE Active=1 ";
													if($DesignationRecID!=5)
													{
													$SelectModalDistributorTxt.=" AND d.RegionRecID=:RegionRecID
																			AND (d.TerritoryRecID=:TerritoryRecID) 
																			AND (d.RegionTerritoryHQRecID=:HeadquarterRecID)";
													}
													$SelectModalDistributorTxt.=" ORDER BY CustomerName"; //AND p.MonthRecID=:MonthRecID
													
													$SelectModalDistributorQry = $pdo->prepare($SelectModalDistributorTxt);
													if($DesignationRecID!=5)
													{
														$SelectModalDistributorQry->bindValue('RegionRecID',$RegionRecID);
														$SelectModalDistributorQry->bindValue('TerritoryRecID',$TerritoryRecID);
														$SelectModalDistributorQry->bindValue('HeadquarterRecID',$HeadquarterRecID);
													}
												//	$SelectModalDistributorQry->bindValue('MonthRecID',$MonthRecID);
													$SelectModalDistributorQry->execute();
													$SelectModalDistributorQryDS = $SelectModalDistributorQry->fetchAll();
													foreach($SelectModalDistributorQryDS as $mdrow)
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
											
										
								
										
										<div class="col-md-1" >
											<button type="button" class="btn btn-primary " name="modalsearch" id="modalsearch" value="modalsearch" onClick="ModalSearchBtnFunction();" >
												<i class="fa fa-search" ></i> Search
											</button>
										</div>
									
									
									<!--<div class="row">
										<div class="col-md-1" style="margin-left:-5%">
											<button type="button" class="btn btn-outline-danger btn-sm"  id="modalresetbtn" name="modalresetbtn" value="modalresetbtn" onClick="ModalResetBtnFunction();">
												<i class="fa fa-undo"></i> Reset
											</button>
										</div>
										</div>-->
										</div></div>
									</div>
									<?php $SelectTargetChildTxt = "	SELECT * FROM productsegmenttemp pst ORDER BY SerialNo ";
										$SelectTargetChildQry = $pdo->prepare($SelectTargetChildTxt);
										
										$SelectTargetChildQry->execute();
										$SelectTargetChildQryDS = $SelectTargetChildQry->fetchAll();
										$C=1;
										foreach($SelectTargetChildQryDS as $tcrow)
										{
										//	$data['ProductSegment']			= $tcrow['Alias'];	
											${'COL'.$C}= $tcrow['Alias'];		
											$C++;
										}	
										
									?>
									
									<table id="ChildModalTablex" class="table table-responsive dataTable table-bordered stripe hover compact" style="visibility:hidden;" cellpadding="0" cellspacing="0" width="100%" >
									<thead>
									
									<tr style="width:100%;">
										<th width="15%" id="Viewth" style="text-align:left;">Month</th>
										
										
										<?php
										for($j=1;$j<$C;$j++)
										{
										 echo '<th width="6%" id="Viewth" style="text-align:left;" >'.${'COL'.$j}.'</th>'; //style="text-align:left;"
										}
										?>
					
									</tr>
									</thead>
									
									<tbody>
									</tbody>
									</table>
								</div>
								<!-------------------------------------Body------------------------------>
								<div class="modal-footer">
									<!--<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>-->
									
									<button type="button" form="TargetPageTable" class="btn btn-primary" name="ModalMainAddBtn" id="ModalMainAddBtn" onClick="AddModalEditedRecordsInChild();" >Update</button> <!-- -->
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
<?php 
include('../../common/footer.php');
?>



<script>

$(document).ready(function() {
	

//var Month					= document.getElementById('Month').value.trim();

var LoggedInUser			= document.getElementById('LoggedInUser').value.trim();
var RegionApplicable		= document.getElementById('RegionApplicable').value.trim();
var TerritoryApplicable		= document.getElementById('TerritoryApplicable').value.trim();
var HeadquarterApplicable	= document.getElementById('HeadquarterApplicable').value.trim();

var LogInDesignationRecID	= document.getElementById('LogInDesignationRecID').value.trim();


	if(RegionApplicable!=1)
	{
		 document.getElementById('RegionDiv').style.display= "block";
		 var RegionRecID				= document.getElementById('RegionRecID').value.trim();
		 document.getElementById('RegionTextDiv').style.display= "none";
	}
	else
	{
		 document.getElementById('RegionDiv').style.display= "none";
		 var RegionRecID			= document.getElementById('LoggedINRegionRecID').value.trim();
		 document.getElementById('RegionTextDiv').style.display= "block";
	}

	if(TerritoryApplicable!=1)
	{
		 document.getElementById('TerritoryDiv').style.display= "block";
		 var TerritoryRecID 			= document.getElementById('TerritoryRecID').value.trim();
		 document.getElementById('TerritoryTextDiv').style.display= "none";
	}
	else
	{
		 document.getElementById('TerritoryDiv').style.display= "none";
		 var TerritoryRecID		= document.getElementById('LoggedINTerritoryRecID').value.trim();
		 document.getElementById('TerritoryTextDiv').style.display= "block";
	}

	if(HeadquarterApplicable!=1)
	{
		 document.getElementById('HeadquarterDiv').style.display= "block";
		 var RegionTerritoryHQRecID	= document.getElementById('RegionTerritoryHQRecID').value.trim();
		 document.getElementById('HeadquarterTextDiv').style.display= "none";
	}
	else
	{
		 document.getElementById('HeadquarterDiv').style.display= "none";
		 var RegionTerritoryHQRecID	= document.getElementById('LoggedINHeadquarterRecID').value.trim();
		 document.getElementById('HeadquarterTextDiv').style.display= "block";
	}



//alert(daterange);
//alert(uploadeddaterange);
//var DocDateRange	 	= document.getElementById('DocDateRange');
//var UDRange	 			= document.getElementById('UDRange');



	$('#TargetViewTable').DataTable( {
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
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft" ,"orderable": false},
				
					{class: "Viewtd resultstdcenter","orderable": false}
					
				  ],
		ajax:{
				url :"getTarget.php", // json datasource
				type: "post",  // method  , by default get
				data:{RegionRecID:RegionRecID,TerritoryRecID:TerritoryRecID,RegionTerritoryHQRecID:RegionTerritoryHQRecID,LogInDesignationRecID:LogInDesignationRecID,SORecID:LoggedInUser},
				
				error: function(jxhr){ // error handling
				alert(jxhr.responseText);
					$(".history-grid-error").html("");
					$("#TargetViewTable").append('<tbody class="history-grid-error"><tr><th colspan="10" style="text-align:left">No data found in the server</th></tr></tbody>');					 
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
<script type="text/javascript" src="../../js/custom/Target.js"></script>
<script src="../../js/custom/Common/dataTables.fixedColumns.min.js"></script><!--For fixed header and column-->