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

$RTHQName = '';
$InitiatedBy = $AuthorisedBy = $ApprovedBy = $AcceptedBy = '';
$FilDistributorRecID = $FilProductSegmentRecID = $FilInvoiceNo = $FilProductRecID = '';
$ModalDistributorRecID = $ModalProductSegmentRecID = $ModalInvoiceNo = $ModalProductText = $ModalMonthRecID=$ModalYearRecID='';
$valid=0;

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
$SelectHeaderDetails = $pdo->prepare("SELECT RegionName,TerritoryName,RegionTerritoryHQName,FinYear,MonthName,rsh.RegionRecID,rsh.TerritoryRecID,rsh.HeadquarterRecID,Post,fym.RecID as MonthRecID, EmployeeName,EmployeeCode,NoChildPost
										FROM retail_sale_header rsh 
										LEFT JOIN region r ON r.RecID=rsh.RegionRecID
										LEFT JOIN region_territory rt ON rt.RecID=rsh.TerritoryRecID
										LEFT JOIN region_territory_hq rthq ON rthq.RecID=rsh.HeadquarterRecID
										LEFT JOIN fin_year_month fym ON fym.RecID=rsh.FinYearMonthRecID
										LEFT JOIN fin_year fy ON fy.RecID=fym.FinYearRecID
										LEFT JOIN employee e on rsh.SORecID=e.RecID
										WHERE rsh.RecID=:RetailSaleRecID");
$SelectHeaderDetails->bindValue('RetailSaleRecID',$RetailSaleRecID);
$SelectHeaderDetails->execute();
$SelectHeaderDetailsDS 	= $SelectHeaderDetails->fetch();
$RegionName				= $SelectHeaderDetailsDS['RegionName'];
$TerritoryName			= $SelectHeaderDetailsDS['TerritoryName'];
$RegionTerritoryHQName	= $SelectHeaderDetailsDS['RegionTerritoryHQName'];
$FinYear				= $SelectHeaderDetailsDS['FinYear'];
$MonthName 				= $SelectHeaderDetailsDS['MonthName'];
$HdRegionRecID			= $SelectHeaderDetailsDS['RegionRecID'];
$HdTerritoryRecID 		= $SelectHeaderDetailsDS['TerritoryRecID'];
$HdHeadquarterRecID		= $SelectHeaderDetailsDS['HeadquarterRecID'];
$Post					= $SelectHeaderDetailsDS['Post'];
$MonthRecID				= $SelectHeaderDetailsDS['MonthRecID'];
$HeaderEmployeeName     = $SelectHeaderDetailsDS['EmployeeName'];
$HeaderEmployeeCode     = $SelectHeaderDetailsDS['EmployeeCode'];

$RBatchName 	= $RegionName;
$TBatchName 	= $TerritoryName;
$HQBatchName 	= $RegionTerritoryHQName;
$MBatchName 	= $MonthName;
$YBatchName 	= $FinYear;

$NoChildPost    = $SelectHeaderDetailsDS['NoChildPost'];

//Check if this is the first record of HQ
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


if(isset($_POST['nochildpostBtn']))
{
/*
$UpdatePost = $pdo->prepare("UPDATE retail_sale_header SET Post=1,PostedByUserRecID=:LoggedInUser,PostDateTime=:PostedDateTime WHERE RecID=:RetailSaleHdRecID");
$UpdatePost->bindValue('LoggedInUser',$LoggedInUser);
$UpdatePost->bindValue('PostedDateTime',$PostedDateTime);
$UpdatePost->bindValue('RetailSaleHdRecID',$RetailSaleRecID);
$UpdatePost->execute();
*/
	$UpdateNCPHeader = $pdo->prepare("UPDATE retail_sale_header SET NoChildPost=1,Post=1,NoChildPostedByRecID=:NoChildPostedByRecID,NoChildPostDate=:NoChildPostDateTime
											WHERE RecID=:RetailSaleHdRecID");
	$UpdateNCPHeader->bindValue('RetailSaleHdRecID',$RetailSaleRecID);
	$UpdateNCPHeader->bindValue('NoChildPostedByRecID',$LoggedInUser);
	$UpdateNCPHeader->bindValue('NoChildPostDateTime',$PostedDateTime);
	$UpdateNCPHeader->execute();

			if(!headers_sent())	
			{
				header("Location:RetailSaleView.php");
			}
			else
			{
				echo "<script>window.location.href='RetailSaleView.php';</script>";
			}
}

if(isset($_POST['postBtn']))
{
/*
$UpdateQtySold = $pdo->prepare("UPDATE primarysale 
							   SET QuantitySold=(SELECT retail_sale_ch.Quantity 
							   FROM retail_sale_ch  
							   WHERE primarysale.InvoiceNo = retail_sale_ch.InvoiceNo AND primarysale.ProductPackSizeRecID=retail_sale_ch.ProductPacksizeRecID
							   AND RetailSaleHDRecID=:RetailSaleHdRecID)");
$UpdateQtySold->bindValue('RetailSaleHdRecID',$RetailSaleRecID);
*/
/*
$UpdateQtySold = $pdo->prepare("UPDATE primarysale ps
										INNER JOIN
										(
											SELECT SUM(Quantity * PackSize) AS QuantitySum, ProductPackSizeRecID,InvoiceNo,DistributorRecID
							   				FROM retail_sale_ch 
											WHERE RetailSaleHDRecID=:RetailSaleHdRecID GROUP BY InvoiceNo,ProductPackSizeRecID
										) Y ON Y.ProductPackSizeRecID=ps.ProductPackSizeRecID
										AND Y.DistributorRecID=ps.DistributorRecID
										AND Y.InvoiceNo=ps.InvoiceNo
									
										SET ps.QuantitySold=ps.QuantitySold+Y.QuantitySum");
$UpdateQtySold->bindValue('RetailSaleHdRecID',$RetailSaleRecID);
$UpdateQtySold->execute();
*/

$UpdateQtySold = $pdo->prepare("UPDATE primarysale ps
										INNER JOIN
										(
											SELECT SUM(Quantity * PackSize) AS QuantitySum, PrimarySaleRecID
							   				FROM retail_sale_ch 
											WHERE RetailSaleHDRecID=:RetailSaleHdRecID 
                                            GROUP BY PrimarySaleRecID
										) Y ON Y.PrimarySaleRecID=ps.RecID
									
										SET ps.QuantitySold=ps.QuantitySold+Y.QuantitySum");
    
$UpdateQtySold->bindValue('RetailSaleHdRecID',$RetailSaleRecID);
$UpdateQtySold->execute();

$UpdatePost = $pdo->prepare("UPDATE retail_sale_header SET Post=1,PostedByUserRecID=:LoggedInUser,PostDateTime=:PostedDateTime WHERE RecID=:RetailSaleHdRecID");
$UpdatePost->bindValue('LoggedInUser',$LoggedInUser);
$UpdatePost->bindValue('PostedDateTime',$PostedDateTime);
$UpdatePost->bindValue('RetailSaleHdRecID',$RetailSaleRecID);
$UpdatePost->execute();

			if(!headers_sent())	
			{
				header("Location:RetailSaleView.php");
			}
			else
			{
				echo "<script>window.location.href='RetailSaleView.php';</script>";
			}
}


if(isset($_POST['unpostBtn']))
{


$UpdatePost = $pdo->prepare("UPDATE retail_sale_header SET Post=0,NoChildPost=0,PostedByUserRecID=:LoggedInUser,PostDateTime=:PostedDateTime WHERE RecID=:RetailSaleHdRecID");
$UpdatePost->bindValue('LoggedInUser',$LoggedInUser);
$UpdatePost->bindValue('PostedDateTime',$PostedDateTime);
$UpdatePost->bindValue('RetailSaleHdRecID',$RetailSaleRecID);
$UpdatePost->execute();
/*
$UpdateQtySold = $pdo->prepare("UPDATE primarysale ps
										INNER JOIN
										(
											SELECT SUM(Quantity * PackSize) AS QuantitySum, ProductPackSizeRecID,InvoiceNo,DistributorRecID
							   				FROM retail_sale_ch 
											WHERE RetailSaleHDRecID=:RetailSaleHdRecID GROUP BY InvoiceNo,ProductPackSizeRecID
										) Y ON Y.ProductPackSizeRecID=ps.ProductPackSizeRecID
										AND Y.DistributorRecID=ps.DistributorRecID
										AND Y.InvoiceNo=ps.InvoiceNo
									
										SET ps.QuantitySold=ps.QuantitySold-Y.QuantitySum");*/
    
$UpdateQtySold = $pdo->prepare("UPDATE primarysale ps
										INNER JOIN
										(
											SELECT SUM(Quantity * PackSize) AS QuantitySum, PrimarySaleRecID
							   				FROM retail_sale_ch 
											WHERE RetailSaleHDRecID=:RetailSaleHdRecID 
                                            GROUP BY PrimarySaleRecID
										) Y ON Y.PrimarySaleRecID=ps.RecID
									
										SET ps.QuantitySold=ps.QuantitySold-Y.QuantitySum");
    
$UpdateQtySold->bindValue('RetailSaleHdRecID',$RetailSaleRecID);
$UpdateQtySold->execute();

			if(!headers_sent())	
			{
				header("Location:RetailSaleView.php");
			}
			else
			{
				echo "<script>window.location.href='RetailSaleView.php';</script>";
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
  top: 10px;
  right: 480px;
  bottom: 0;
  left: 0px;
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
	<li class="breadcrumb-item"><a href="../RetailSale/RetailSaleView.php">Retail Sale</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-charts"></i><strong class="h5"> Retail Sale </strong>
				
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						<?php if($Post==0 && $ProductInChildCount>0 && $LogInDesignationRecID==5)
						{ ?>
						<button type="submit"  name="postBtn" id="postBtn" title="Post" <?php if($Edit!=2){?>class="btn btn-outline-danger btn-sm" <?php }else{?> class="btn btn-outline-secondary btn-sm" disabled="disabled" <?php }?> form="RetailSalePage" onClick="return ConfirmBoxMsg();"><i class="fa fa-lock">&nbsp;Post</i></button>
						<?php }?>
						
						<?php 
						if($ProductInChildCount<=0 && $NoChildPost==0)
						{
						?>
						<button type="submit" class="btn btn-outline-danger btn-sm" name="nochildpostBtn" id="nochildpostBtn" title="Post Without Sales" form="RetailSalePage"><i class="fa fa-lock">&nbsp;POST</i></button>
						<?php 
						}
						?>
						
                        <?php if($Post==1 &&  $LogInDesignationRecID==5)
                        {?>
                         <button type="submit" class="btn btn-outline-danger btn-sm" name="unpostBtn" id="unpostBtn" form="RetailSalePage"><i class="fa fa-unlock">&nbsp;Unpost</i></button>
					
					   <?php } ?>
					
						
					</div>
				</div>
				
					
				<div class="card-actions">
					<button onClick="window.location='../RetailSale/RetailSaleView.php'"><span class="text-muted"><i class="fa fa-close"></i></span></a></button>
				</div>
			</div>
			
			
			
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<?php /*?><div class="row">
					<div class="col-md-6">
						<span class="badge badge-info" data-toggle="tooltip" data-placement="top" title="Region" style="font-size:14px"><?php echo $RBatchName;?></span>
						<span class="badge badge-success" data-toggle="tooltip" data-placement="top" title="Territory" style="font-size:14px"><?php echo $TBatchName;?></span>
						<span class="badge badge-warning" data-toggle="tooltip" data-placement="top" title="Headquarter" style="font-size:14px"><?php echo $HQBatchName?></span>
						<span class="badge badge-danger" data-toggle="tooltip" data-placement="top" title="Month - Year" style="font-size:14px"><?php echo $MBatchName;?> - <?php echo $YBatchName;?></span>
						
					</div>
				</div><?php */?>
<div class="row">
	<div class="col-sm-1">
		<div class="callout callout-info">
			<small class="text-muted">Region</small>
			<br>
			<strong class="h5"><?php echo $RBatchName;?></strong>
			<div class="chart-wrapper">
				<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
			</div>
		</div>
	</div>
	<div class="col-sm-2">
		<div class="callout callout-success">
			<small class="text-muted">Territory</small>
			<br>
			<strong class="h5"><?php echo $TBatchName;?></strong>
			<div class="chart-wrapper">
			
			</div>
		</div>
	</div>
		<div class="col-sm-2">
		<div class="callout callout-warning">
			<small class="text-muted">Headquarter</small>
			<br>
			<strong class="h5"><?php echo $HQBatchName;?></strong>
			<div class="chart-wrapper">
				
			</div>
		</div>
	</div>
	<div class="col-sm-3">
		<div class="callout callout-danger">
			<small class="text-muted">Month - Year</small>
			<br>
			<strong class="h5"><?php echo $MBatchName;?> - <?php echo $YBatchName;?></strong>
			<div class="chart-wrapper">
				
			</div>
		</div>
	</div>	
	<div class="col-sm-4">
		<div class="callout callout-primary">
			<small class="text-muted">Employee Code - Name</small>
			<br>
			<strong class="h5"><?php echo $HeaderEmployeeCode;?> - <?php echo $HeaderEmployeeName ?></strong>
			<div class="chart-wrapper">
				
			</div>
		</div>
	</div>	
			
				                      
				    
</div>
									
				<div  class="float-right" style="padding-right:15px; vertical-align:middle; padding-top:3px;">
				<div class="row">
				<!--------------------------------------------------------------------------------------------------------------------------------------------------->
					<div class="input-group-btn"> 
						<div class="btn-group" role="group"> 
							<div class="dropdown dropdown-sm" id="Dropdowndiv" >
								<form name="RetailSalePage" id="RetailSalePage" action="RetailSaleChild.php?Edit=<?php echo $Edit;?>&RetailSaleRecID=<?php echo $RetailSaleRecID; ?>&BtnType=<?php echo $BtnType;?>" method="post" class="form-horizontal" role="form">
								
									
									<input type="hidden" name="LogInDesignationRecID" id="LogInDesignationRecID" value="<?php echo $LogInDesignationRecID;?>" />
									<input type="hidden" name="RetailSaleRecID" id="RetailSaleRecID" value="<?php echo $RetailSaleRecID;?>" />
									<input type="hidden" name="Edit" id="Edit" value="<?php echo $Edit;?>" />
									<input type="hidden" name="BtnType" id="BtnType" value="<?php echo $BtnType;?>" />
									<input type="hidden" name="totalChildRow" id="totalChildRow" value="<?php echo $ProductInChildCount;?>" />
									<input type="hidden" name="LoggedInUser" id="LoggedInUser" value="<?php echo $LoggedInUser;?>" />
									<input type="hidden" name="MonthRecID" id="MonthRecID" value="<?php echo $MonthRecID;?>" />
									
									
									<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
										<i class="fa fa-filter "></i>&nbsp; Filter
									</button>		
									<div class="dropdown-menu dropdown-menu-right" style="width:450px;">
										<div class="row">
											<div class="col-md-6" style="padding-left:40px;">
												<div class="form-group" align="left" style="border:0px solid #000000">
												<label class="control-label-sm" for="FilDistributorRecID"> Distributor : </label>
												<select class="form-control form-control-sm" name="FilDistributorRecID" id="FilDistributorRecID" style="width:160px;">
												<option value="">SELECT</option>
												<?php
												$SelectDistributorQryTxt ="SELECT DISTINCT DistributorName,d.RecID AS DRecID,DistributorCode
																			FROM distributor d
																			LEFT JOIN distributor_ch dc ON dc.DistributorRecID=d.RecID 
																			LEFT JOIN primarysale p ON p.DistributorRecID=d.RecID
																			
																			LEFT JOIN retail_sale_ch rsc ON rsc.DistributorRecID=d.RecID AND rsc.RetailSaleHDRecID=:RetailSaleRecID
																			WHERE Active=1 AND dc.RegionRecID=:RegionRecID
																			AND (dc.TerritoryRecID=:TerritoryRecID) 
																			AND (dc.HeadquarterRecID=:HeadquarterRecID)
																			AND p.QuantitySold<p.PackSizeQty AND rsc.RetailSaleHDRecID=:RetailSaleRecID 
																			ORDER BY DistributorName"; //AND p.MonthRecID=:MonthRecID  LEFT JOIN retail_sale_header rsh ON rsh.FinYearMonthRecID=p.MonthRecID
												$SelectDistributorQry = $pdo->prepare($SelectDistributorQryTxt);
												$SelectDistributorQry->bindValue('RegionRecID',$HdRegionRecID);
												$SelectDistributorQry->bindValue('TerritoryRecID',$HdTerritoryRecID);
												$SelectDistributorQry->bindValue('HeadquarterRecID',$HdHeadquarterRecID);
												$SelectDistributorQry->bindValue('RetailSaleRecID',$RetailSaleRecID);
											//	$SelectDistributorQry->bindValue('MonthRecID',$MonthRecID);
												$SelectDistributorQry->execute();
												$SelectDistributorQryDS = $SelectDistributorQry->fetchAll();
												foreach($SelectDistributorQryDS as $drow)
												{
													$DRecID				= $drow['DRecID'];
													$DDistributorName	= $drow['DistributorName'];
													$DDistributorCode   = $drow['DistributorCode'];
												?>
												<option value="<?php echo $DRecID;?>" <?php if($DRecID==$FilDistributorRecID){?> selected="selected"<?php }?>><?php echo $DDistributorCode; ?> - <?php echo $DDistributorName;?></option>
												<?php
												}
												?>
												</select>
												</div>
											</div>
											<div class="col-md-6" style="padding-left:40px;">		
												<div class="form-group" align="left" style="border:0px solid #000000">
												<label class="control-label-sm" for="FilProductSegmentRecID"> Product Segment :</label>
												<select class="form-control form-control-sm" name="FilProductSegmentRecID" id="FilProductSegmentRecID" 
												style="width:160px;" >
												<option value="">SELECT</option>
												<?php
												$SelectProductGroupTxt = "SELECT DISTINCT pg.RecID,ProductSegment FROM product p
																				LEFT JOIN productsegment pg ON pg.RecID=p.ProductSegmentRecID 
																				LEFT JOIN retail_sale_ch ch ON ch.ProductSegmentRecID=pg.RecID
																				LEFT JOIN retail_sale_header rsh ON rsh.RecID=ch.RetailSaleHDRecID
																				WHERE ProductSegment!='' AND rsh.RecID=$RetailSaleRecID ";
												
												$SelectProductGroupTxt.= " ORDER BY ProductSegment";
												$SelectProductGroupQry = $pdo->prepare($SelectProductGroupTxt);
												
												$SelectProductGroupQry->execute();
												$SelectProductGroupQryDS = $SelectProductGroupQry->fetchAll();
												foreach($SelectProductGroupQryDS as $pgrow)
												{
													$PGRecID		= $pgrow['RecID'];
													$PGProductSegment	= $pgrow['ProductSegment'];
												?>
												<option value="<?php echo $PGRecID;?>" <?php if($PGRecID==$FilProductSegmentRecID){?> selected="selected"<?php }?>><?php echo $PGProductSegment;?></option>
												<?php
												}
												?>
												</select>
												</div>
											</div>
											
											<div class="col-md-6" style="padding-left:40px;">		
												<div class="form-group" align="left" style="border:0px solid #000000">
												<label class="control-label-sm" for="FilInvoiceNo"> Invoice No :</label>
												<input type="text" class="form-control form-control-sm" style="width:160px;" id="FilInvoiceNo" name="FilInvoiceNo" 
												placeholder="Invoice No"  value="<?php echo $FilInvoiceNo;?>">
												
												</div>
											</div>
											
											<div class="col-md-6" style="padding-left:40px;">	
												<div class="form-group" align="left" style="border:0px solid #000000">
												<label class="control-label-sm" for="FilProductRecID"> Product :</label>
												<select class="form-control form-control-sm" name="FilProductRecID" id="FilProductRecID" style="width:160px;" <?php if($HQSpecific==1){?> disabled="disabled"<?php }?>>
												<option value="">SELECT</option>
												<?php
												//$SelectProductQry = $pdo->prepare("SELECT * FROM product ORDER BY ProductName");
												
												$SelectProductTxt = "SELECT DISTINCT p.RecID as PRecID, p.ProductName FROM product p 
																	LEFT JOIN retail_sale_ch ch ON ch.ProductRecID=p.RecID
																	LEFT JOIN retail_sale_header rsh ON rsh.RecID=ch.RetailSaleHDRecID 
																	WHERE  p.RecID!=-1 AND rsh.RecID=$RetailSaleRecID ";
												if($FilDistributorRecID!=''){$SelectProductTxt.= " AND DistributorRecID=:DistributorRecID";}
												if($FilProductSegmentRecID!=''){$SelectProductTxt.= " AND ProductSegmentRecID=:ProductSegmentRecID";}
											
												$SelectProductTxt.= " ORDER BY ProductName";
												$SelectProductQry = $pdo->prepare($SelectProductTxt);
												if($FilDistributorRecID!=''){$SelectProductQry->bindValue('DistributorRecID',$FilDistributorRecID);}
												if($FilProductSegmentRecID!=''){$SelectProductQry->bindValue('ProductSegmentRecID',$FilProductSegmentRecID);}
									
												
												$SelectProductQry->execute();
												$SelectProductQryDS = $SelectProductQry->fetchAll();
												foreach($SelectProductQryDS as $prow)
												{
													$PRecID			= $prow['PRecID'];
													$PProductName	= $prow['ProductName'];
												?>
												<option value="<?php echo $PRecID;?>" <?php if($PRecID==$FilProductRecID){?> selected="selected"<?php }?>><?php echo $PProductName;?></option>
												<?php
												}
												?>
												</select>
												</div>
											</div>
											<div class="col-md-6" style="padding-left:40px;">
												<div class="form-group">
													<button type="button" class="btn btn-primary btn-sm" name="mainfiltersearch" id="mainfiltersearch" value="search" onClick="MainChildDataTableLoad();">
														<i class="fa fa-search"></i>Search</button>
													&nbsp;&nbsp;
													<button type="button" class="btn btn-outline-danger btn-sm"  id="mainfilterresetbtn" name="mainfilterresetbtn" value="reset" onClick="FilterResetFunc();">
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
					<!--------------------------------------------------------------------------------------------------------------------------------------------------->
					<?php 
					/*if($LogInDesignationRecID==3)
					{*/
					?>
					&nbsp;&nbsp;
					<button type="button" <?php if($Edit!=2){?>class="btn btn-success btn-sm" <?php }else{?> class="btn btn-outline-secondary btn-sm" disabled="disabled" <?php }?> name="AddnewBtn" id="AddnewBtn" data-toggle="modal" data-target="#largeModal" onClick="openModal();"><i class="fa fa-plus"></i>&nbsp; Add New</button>
					<?php
					//}
					?>
					&nbsp;&nbsp;
                    <?php if($ProductInChildCount>=1)
                    { ?>
                     <form name="RetailSaleDeletePage" id="RetailSaleDeletePage" action="RetailSaleChild.php?Edit=<?php echo $Edit;?>&RetailSaleRecID=<?php echo $RetailSaleRecID; ?>&BtnType=<?php echo $BtnType;?>" method="post" class="form-horizontal" role="form">
                        <button type="button" <?php if($Edit!=2){?>class="btn btn-danger btn-sm" <?php }else{?> class="btn btn-outline-secondary btn-sm" disabled="disabled" <?php }?> name="deleteBtn" id="deleteBtn" onclick="return MultipleDelete();" > 
						<i class="fa fa-trash"></i>&nbsp; Multiple Delete </button>
                        </form>
					<?php } ?>
					</div>
				</div>
				
				<div style="margin-top:4%">
			
					<form id="RetailSaleNewForm" method="post" action="RetailSaleChildNew.php?Edit=<?php echo $Edit;?>&RetailSaleRecID=<?php echo $RetailSaleRecID; ?>&BtnType=<?php echo $BtnType;?>" enctype="multipart/form-data" role="form">
					<input type="hidden" name="BtnType" id="BtnType" value="<?php echo $BtnType;?>">
					<table id="ChildMainTable" class="table table-striped table-bordered table-hover datatable compact" cellpadding="0" cellspacing="0" width="100%" >
					<thead>
					<tr>
						<th width="6%" id="Viewth" style="text-align:left; vertical-align:top;">Distributor</th>
                        <th width="12%" id="Viewth" style="text-align:left; vertical-align:top;">Invoice Date</th>
						<th width="6%" id="Viewth" style="text-align:left; vertical-align:top;">Invoice No</th>
						<th width="4%" id="Viewth" style="text-align:left; vertical-align:top;">Prod. Seg.</th>
						<th width="6%" id="Viewth" style="text-align:left; vertical-align:top;">Prod. Code</th>
						<th width="7%" id="Viewth" style="text-align:left; vertical-align:top;">Product</th>
						<th width="7%" id="Viewth" style="text-align:left; vertical-align:top;">Mfg Date</th>
						<th width="7%" id="Viewth" style="text-align:left; vertical-align:top;">Expiry Date</th>
							<th width="6%" id="Viewth" style="text-align:left; vertical-align:top;">Primary Sale Qty</th>
							<th width="7%" id="Viewth" style="text-align:left; vertical-align:top;">Avail. Qty</th>
						<th width="5%" id="Viewth" style="text-align:right; vertical-align:top;">Quantity <?php if($Edit!=2){?><font color="#FF0000">*</font><?php } ?></th>
						<th width="5%" id="Viewth" style="text-align:right; vertical-align:top;">PackSize</th>
						<th width="6%" id="Viewth" style="text-align:right; vertical-align:top;">UnitSize</th>
						<th width="5%" id="Viewth" style="text-align:left; vertical-align:top;">UOM</th>
						
						<th width="8%" id="Viewth" style="text-align:right; vertical-align:top;">NR <?php if($Edit!=2){?><font color="#FF0000">*</font><?php } ?></th>
						<th width="8%" id="Viewth" style="text-align:right; vertical-align:top;">Amount</th>
						<th width="16%" id="Viewth" style="text-align:center; vertical-align:top;">Action</th>
					</tr>
					</thead>
					
					<tbody>
					</tbody>
					</table>
					
					<div class="row">
					<div class="form-group col-sm-6">
					<?php
					if($CountOfHQ==1 && $ProductInChildCount<=0 && ($LogInDesignationRecID==3 || $LogInDesignationRecID==7 || $LogInDesignationRecID==8 || $LogInDesignationRecID==9))
					{
					?>
					
						<button type="button" class="btn btn-secondary" name="BackBtn" id="BackBtn" onClick="location.href='RetailSaleNew.php?Edit=<?php echo $Edit;?>&RetailSaleRecID=<?php echo $RetailSaleRecID; ?>&BtnType=<?php echo $BtnType;?>'">Back</button>
					
					<?php
					}
					?>
					&nbsp; 
					<button type="button" class="btn btn-primary" name="MainSaveBtn" id="MainSaveBtn" onClick="location.href='RetailSaleView.php'"><i class="fa fa-check"></i>&nbsp; Save</button>
					</div>
					</div>
					
					
					
					<div class="modal fade" id="largeModal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
						<div class="modal-dialog modal-lg" role="document" >
							<div class="modal-content" style="min-height:620px; width:1400px">
								<div class="modal-header">
									<h4 class="modal-title">Products</h4>
									<button type="button" name="ModalCloseBtn" id="ModalCloseBtn" class="close" data-dismiss="modal" aria-label="Close" onClick="OnModalClose();" >
										<span aria-hidden="true">X</span>
									</button>
								</div>
								<!-------------------------------------Body------------------------------>
								<div class="modal-body">
									<div class="row">
										<div class="col-md-5">
											<div class="row">
												<div class="col-md-5" style="padding-right:0%">
													<div class="form-group checkbox checkbox-info checkbox-square">
														<input type="checkbox" name="ModalDistributorChk" id="ModalDistributorChk" <?php if($ModalDistributorRecID!=''){?> checked="checked"<?php }?> />
														<label class="control-label-sm" for="ModalDistributorChk">Distributor<font style="color:#FF0000">*</font></label>
													</div>
												</div>
												
												<div class="col-md-7">
											
											<!--$SelectModalDistributorQry = $pdo->prepare("SELECT d.RecID AS DRecID,DistributorName
																									FROM distributor d
																									LEFT JOIN distributor_ch dc ON dc.DistributorRecID=d.RecID 
																									
																									WHERE Active=1 AND dc.RegionRecID=:RegionRecID
																									AND (dc.TerritoryRecID=:TerritoryRecID) 
																									AND (dc.HeadquarterRecID=:HeadquarterRecID)
																									ORDER BY DistributorName");-->
													<select class="form-control" name="ModalDistributorRecID" id="ModalDistributorRecID" required 
													oninvalid="toastr.error('Select Distributor!','',{'closeButton':'true'});" >
													<option value="">SELECT</option>
													<?php
													$SelectModalDistributorQry = $pdo->prepare("SELECT DISTINCT DistributorName,d.RecID AS DRecID,DistributorCode
																							FROM distributor d
																							LEFT JOIN distributor_ch dc ON dc.DistributorRecID=d.RecID 
																							LEFT JOIN primarysale p ON p.DistributorRecID=d.RecID
																							LEFT JOIN retail_sale_header rsh ON rsh.FinYearMonthRecID=p.MonthRecID
																							WHERE Active=1 AND dc.RegionRecID=:RegionRecID
																							AND (dc.TerritoryRecID=:TerritoryRecID) 
																							AND (dc.HeadquarterRecID=:HeadquarterRecID)
																							AND p.QuantitySold<p.PackSizeQty AND p.MonthRecID<=:MonthRecID
																							ORDER BY DistributorName"); //AND p.MonthRecID=:MonthRecID
													$SelectModalDistributorQry->bindValue('RegionRecID',$HdRegionRecID);
													$SelectModalDistributorQry->bindValue('TerritoryRecID',$HdTerritoryRecID);
													$SelectModalDistributorQry->bindValue('HeadquarterRecID',$HdHeadquarterRecID);
													$SelectModalDistributorQry->bindValue('MonthRecID',$MonthRecID);
													$SelectModalDistributorQry->execute();
													$SelectModalDistributorQryDS = $SelectModalDistributorQry->fetchAll();
													foreach($SelectModalDistributorQryDS as $mdrow)
													{
														$MDRecID				= $mdrow['DRecID'];
														$MDDistributorName		= $mdrow['DistributorName'];
														$MDistributorCode       = $mdrow['DistributorCode'];
													?>
													<option value="<?php echo $MDRecID;?>" 
													<?php if($MDRecID==$ModalDistributorRecID){?> selected="selected"<?php }?>><?php echo $MDistributorCode; ?> - <?php echo $MDDistributorName;?>
													</option>
													<?php
													}
													?>
													</select>
												</div>
											</div>
										</div>
										
										<div class="col-md-6">
											<div class="row">
												<div class="col-md-5" style="padding-right:0%">
													<div class="form-group checkbox checkbox-info checkbox-square">
														<input type="checkbox" name="ModalProductSegmentChk" id="ModalProductSegmentChk" <?php if($ModalProductSegmentRecID!=''){?> checked="checked"<?php }?> />
														<label class="control-label-sm" for="ModalProductSegmentChk">Product Segment<font style="color:#FF0000">*</font></label>
													</div>
												</div>
												
												<div class="col-md-6">
													<select class="form-control" name="ModalProductSegmentRecID" id="ModalProductSegmentRecID" required 
													oninvalid="toastr.error('Select Product Segment!','',{'closeButton':'true'});" >
													<option value="">SELECT</option>
													<?php
													$SelectModalProductSegmentTxt = "SELECT DISTINCT RecID,ProductSegment FROM productsegment ";
				
													$SelectModalProductSegmentTxt.= " ORDER BY ProductSegment";
													$SelectModalProductSegmentQry = $pdo->prepare($SelectModalProductSegmentTxt);
									
													$SelectModalProductSegmentQry->execute();
													$SelectModalProductSegmentQryDS = $SelectModalProductSegmentQry->fetchAll();
													foreach($SelectModalProductSegmentQryDS as $mpgrow)
													{
														$MPGRecID			= $mpgrow['RecID'];
														$MPGProductsegment	= $mpgrow['ProductSegment'];
													?>
													<option value="<?php echo $MPGRecID;?>" <?php if($MPGRecID==$ModalProductSegmentRecID){?> selected="selected"<?php }?>><?php echo $MPGProductsegment;?></option>

													<?php
													}
													?>
													</select>
												</div>
											</div>
										</div>
										
										<div class="col-md-1" style="margin-left:-5%">
											<button type="button" class="btn btn-primary btn-sm" name="modalsearch" id="modalsearch" value="modalsearch" onClick="ModalSearchBtnFunction();" >
												<i class="fa fa-search" ></i> Search
											</button>
										</div>
									</div>
									
									<div class="row">
										<div class="col-md-5">
											<div class="row">
												<div class="col-md-5">
													<div class="form-group checkbox checkbox-info checkbox-square">
														<input type="checkbox" name="ModalInvoiceNoChk" id="ModalInvoiceNoChk" 
														<?php if($ModalInvoiceNo!=''){?> checked="checked"<?php }?> />
														<label class="control-label-sm" for="ModalInvoiceNoChk">Invoice No </label>
													</div>
												</div>
												
												<div class="col-md-7">
													<?php /*?><input type="text" class="form-control"  id="ModalInvoiceNo"
													 name="ModalInvoiceNo" placeholder="Invoice No"  value="<?php echo $ModalInvoiceNo;?>"><?php */?>
													 
													 <select class="form-control" name="ModalInvoiceNo" id="ModalInvoiceNo" required 
													oninvalid="toastr.error('Select Invoice No!','',{'closeButton':'true'});" >
													<option value="">SELECT</option>
													
													
													
													<?php
													/*$SelectModalInvoiceNoTxt = "SELECT DISTINCT RecID,InvoiceNo FROM primarysale ";
				
													$SelectModalInvoiceNoTxt.= " ORDER BY InvoiceNo";
													$SelectModalInvoiceNoQry = $pdo->prepare($SelectModalInvoiceNoTxt);
									
													$SelectModalInvoiceNoQry->execute();
													$SelectModalInvoiceNoQryDS = $SelectModalInvoiceNoQry->fetchAll();
													foreach($SelectModalInvoiceNoQryDS as $inrow)
													{
														$MINRecID	= $inrow['RecID'];
														$MInvoiceNo	= $inrow['InvoiceNo'];
												*/	?>
													<!--<option value="<?php //echo $MInvoiceNo;?>" <?php //if($MInvoiceNo==$ModalInvoiceNo){?> selected="selected"<?php //}?>><?php //echo $MInvoiceNo;?></option>-->

													<?php
													//}
													?>
													
													
													</select>
												
												</div>
											</div>
										</div>
										
										<div class="col-md-6">
											<div class="row">
												<div class="col-md-5">
													<div class="form-group checkbox checkbox-info checkbox-square">
														<input type="checkbox" name="ModalProductChk" id="ModalProductChk" 
														<?php if($ModalProductText!=''){?> checked="checked"<?php }?> />
														<label class="control-label-sm" for="ModalProductChk">Product</label>
													</div>
												</div>
												
												<div class="col-md-6">
													<input type="text" class="form-control" name="ModalProductText" id="ModalProductText" value="<?php echo $ModalProductText;?>" 
													list="ModalProductList">
													<datalist id="ModalProductList">
													<?php
													$SelectModalProductTxt = "SELECT DISTINCT ProductName FROM product
																			 WHERE ProductSegmentRecID=:ProductSegmentRecID ";
							
													$SelectModalProductTxt.= " ORDER BY ProductName";
													$SelectModalProductQry = $pdo->prepare($SelectModalProductTxt);
													$SelectModalProductQry->bindValue('ProductSegmentRecID',$ModalProductSegmentRecID);
		
													$SelectModalProductQry->execute();
													$SelectModalProductQryDS = $SelectModalProductQry->fetchAll();
													foreach($SelectModalProductQryDS as $mprow)
													{
														//$MPRecID		= $mprow['RecID'];
														$MPProductName	= $mprow['ProductName'];
													?>
													<option value="<?php echo htmlspecialchars($MPProductName);?>">
													<?php
													}
													?>
													</datalist>
												</div>
											</div>
										</div>
										
										<div class="col-md-1" style="margin-left:-5%">
											<button type="button" class="btn btn-outline-danger btn-sm"  id="modalresetbtn" name="modalresetbtn" value="modalresetbtn" onClick="ModalResetBtnFunction();">
												<i class="fa fa-undo"></i> Reset
											</button>
										</div>
                                    </div>
										
                                    <div class="row">	
                                        
                                        <div class="col-md-5">
											<div class="row">
												<div class="col-md-5">
                                                    <div class="form-group checkbox checkbox-info checkbox-square">
														<input type="checkbox" name="ModalYearChk" id="ModalYearChk" 
														<?php if($ModalYearRecID!=''){?> checked="checked"<?php }?> />
												<label class="control-label-sm" for="ModalYearChk">Year</label>
												</div>
                                                </div>
												<div class="col-md-7">
													<select class="form-control" name="ModalYearRecID" id="ModalYearRecID"  >
													<option value="">SELECT</option>
													<?php
													$SelectModalYearTxt = "SELECT DISTINCT fy.RecID,fy.FinYear FROM fin_year fy ";
				
													$SelectModalYearTxt.= " ORDER BY fy.RecID DESC";
													$SelectModalYearQry = $pdo->prepare($SelectModalYearTxt);
									
													$SelectModalYearQry->execute();
													$SelectModalYearQryDS = $SelectModalYearQry->fetchAll();
													foreach($SelectModalYearQryDS as $yrow)
													{
														$YRecID			= $yrow['RecID'];
														$YearName	= $yrow['FinYear'];
													?>
													<option value="<?php echo $YRecID;?>" <?php if($YRecID==$ModalYearRecID){?> selected="selected"<?php }?>><?php echo $YearName;?></option>

													<?php
													}
													?>
													</select>
												</div>
											</div>
										</div>
                                        
                                        <div class="col-md-6">
											<div class="row">
												<div class="col-md-5">
                                                    <div class="form-group checkbox checkbox-info checkbox-square">
														<input type="checkbox" name="ModalYearMonthChk" id="ModalYearMonthChk" 
														<?php if($ModalMonthRecID!=''){?> checked="checked"<?php }?> />
												<label class="control-label-sm" for="ModalYearMonthChk"> Month</label>
												</div>
                                                </div>
												<div class="col-md-6">
													<select class="form-control" name="ModalMonthRecID" id="ModalMonthRecID"  >
													<option value="">SELECT</option>
													<?php
													$SelectModalMonthTxt = "SELECT DISTINCT fym.RecID,fy.FinYear,fym.MonthName FROM fin_year_month fym
                                                    LEFT JOIN fin_year fy ON fy.RecID=fym.FinYearRecID";
				
													$SelectModalMonthTxt.= " ORDER BY fym.RecID DESC";
													$SelectModalMonthQry = $pdo->prepare($SelectModalMonthTxt);
									
													$SelectModalMonthQry->execute();
													$SelectModalMonthQryDS = $SelectModalMonthQry->fetchAll();
													foreach($SelectModalMonthQryDS as $mmrow)
													{
														$MRecID			= $mmrow['RecID'];
														$MMonthName	= $mmrow['FinYear'].' - '.$mmrow['MonthName'];
													?>
													<option value="<?php echo $MRecID;?>" <?php if($MRecID==$ModalMonthRecID){?> selected="selected"<?php }?>><?php echo $MMonthName;?></option>

													<?php
													}
													?>
													</select>
												</div>
											</div>
										</div>
                                        
									</div>
                                    
                                    <div class="row">
                                         <div class="col-md-5">
											<div class="row">
											<div class="col-md-6">
												<div class="form-group checkbox checkbox-info checkbox-square">
														<input type="checkbox" name="ModalOldProductCode" id="ModalOldProductCode"  />
														<label class="control-label-sm" for="ModalOldProductCode"> Show Old Product Code</label>
													</div>
													</div>
											</div>
										</div>
                                        
                                    </div>
									
									
									<table id="ChildModalTable" class="table table-striped table-bordered table-hover datatable compact" cellpadding="0" cellspacing="0" width="100%" >
									<thead>
									<tr>
										<th width="7%" id="Viewth" style="text-align:left; vertical-align:top;">Invoice Date</th>
                                        <th width="7%" id="Viewth" style="text-align:left; vertical-align:top;">Invoice No</th>
										<th width="10%" id="Viewth" style="text-align:left; vertical-align:top;">Prod. Seg.</th>
										<th width="9%" id="Viewth" style="text-align:left; vertical-align:top;">Prod. Code</th>
										<th width="12%" id="Viewth" style="text-align:left; vertical-align:top;">Product</th>
										<th width="12%" id="Viewth" style="text-align:left; vertical-align:top;">Mfg Date</th>
										<th width="12%" id="Viewth" style="text-align:left; vertical-align:top;">Expiry Date</th>
										<th width="6%" id="Viewth" style="text-align:right; vertical-align:top;">Primary Sale Qty</th>
										<th width="6%" id="Viewth" style="text-align:right; vertical-align:top;">Available Qty</th>
										<th width="6%" id="Viewth" style="text-align:right; vertical-align:top;">Quantity</th>
										<th width="9%" id="Viewth" style="text-align:left; vertical-align:top;">Pack Size</th>
										<th width="9%" id="Viewth" style="text-align:left; vertical-align:top;">Unit Size</th>
										<th width="5%" id="Viewth" style="text-align:left; vertical-align:top;">UOM</th>
										<th width="6%" id="Viewth" style="text-align:right; vertical-align:top;">NR</th>
										<th width="6%" id="Viewth" style="text-align:right; vertical-align:top;">Amount</th>
										<th width="15%" id="Viewth" style="text-align:center; vertical-align:top;">Action</th>
									</tr>
									</thead>
									
									<tbody>
									</tbody>
									</table>
								</div>
								<!-------------------------------------Body------------------------------>
								<div class="modal-footer">
									<!--<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>-->
									<button type="button" class="btn btn-primary" name="ModalMainAddBtn" id="ModalMainAddBtn" onClick="AddModalEditedRecordsInChild();">Add</button>
								</div>
							</div>
							<!-- /.modal-content -->
						</div>
						<!-- /.modal-dialog -->
					</div>
					<!-- /.modal -->
					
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
<script type="text/javascript" src="../../js/custom/RetailSaleChild1.10.js"></script>
