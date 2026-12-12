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

$ErrorRetain = '';
$Month = $RegionRecID= $TerritoryRecID = $RegionTerritoryHQRecID = '';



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


$SelectMonthRecIDTxt1	= $pdo->prepare("SELECT  MIN(FinYearMonthRecID) AS MinMonth,MonthName,rsh.RecID
					FROM retail_sale_header rsh
					LEFT JOIN fin_year_month fym ON fym.RecID=rsh.FinYearMonthRecID
					WHERE rsh.Post=0");
$SelectMonthRecIDTxt1->execute();
$SelectMonthRecIDTxt1DS		= $SelectMonthRecIDTxt1->fetch();
$MinMonthRecID		= $SelectMonthRecIDTxt1DS['MinMonth'];
$MonthName			= $SelectMonthRecIDTxt1DS['MonthName'];
$RetailSaleRecID	= $SelectMonthRecIDTxt1DS['RecID'];





$PostedDateTime= date('Y-m-d h:i a');
if(isset($_POST['postBtn']))
{
/*
$UpdateQtySold = $pdo->prepare("UPDATE primarysale ps
										INNER JOIN
										(
											SELECT SUM(rsc.Quantity * rsc.PackSize) AS QuantitySum, rsc.ProductPackSizeRecID,rsc.InvoiceNo,rsc.DistributorRecID
							   				FROM retail_sale_ch rsc
											LEFT JOIN retail_sale_header rsh ON rsh.RecID=rsc.RetailSaleHDRecID
											WHERE rsh.Post!=1 AND rsh.FinYearMonthRecID=:MinMonthRecID GROUP BY rsc.InvoiceNo,rsc.ProductPackSizeRecID
										) Y ON Y.ProductPackSizeRecID=ps.ProductPackSizeRecID
										AND Y.DistributorRecID=ps.DistributorRecID
										AND Y.InvoiceNo=ps.InvoiceNo
									
										SET ps.QuantitySold=ps.QuantitySold+Y.QuantitySum");*/
$UpdateQtySold = $pdo->prepare("UPDATE primarysale ps
										INNER JOIN
										(
											SELECT SUM(rsc.Quantity * rsc.PackSize) AS QuantitySum, rsc.PrimarySaleRecID
							   				FROM retail_sale_ch rsc
											LEFT JOIN retail_sale_header rsh ON rsh.RecID=rsc.RetailSaleHDRecID
											WHERE rsh.Post!=1 AND rsh.FinYearMonthRecID=:MinMonthRecID 
                                            GROUP BY rsc.PrimarySaleRecID
										) Y ON Y.PrimarySaleRecID=ps.PrimarySaleRecID
										
										SET ps.QuantitySold=ps.QuantitySold+Y.QuantitySum");
$UpdateQtySold->bindValue('MinMonthRecID',$MinMonthRecID);
$UpdateQtySold->execute();


$UpdatePost = $pdo->prepare("UPDATE retail_sale_header SET Post=1,PostedByUserRecID=:LoggedInUser,PostDateTime=:PostedDateTime WHERE Post=0 AND FinYearMonthRecID=:MinMonthRecID "); //
$UpdatePost->bindValue('LoggedInUser',$LoggedInUser);
$UpdatePost->bindValue('PostedDateTime',$PostedDateTime);
$UpdatePost->bindValue('MinMonthRecID',$MinMonthRecID);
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
	<li class="breadcrumb-item"><a href="../RetailSale/RetailSaleView.php">Retail Sale</a></li>
	<li class="breadcrumb-item active">Month Close</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-charts"></i><strong class="h5">Retail Sale</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
					
						
						&nbsp;&nbsp;
						
									<form name="RetailSalePostPage" id="RetailSalePostPage"  method="post" class="form-horizontal" 
									role="form">
									<input type="hidden" name="LoggedInUser" id="LoggedInUser" value="<?php echo $LoggedInUser ?>"/>
 									<input type="hidden" name="LogInDesignationRecID" id="LogInDesignationRecID" value="<?php echo $DesignationRecID ?>" />
									<input type="hidden" name="RegionApplicable" id="RegionApplicable" value="<?php echo $RegionApplicable ?>" />
									<input type="hidden" name="TerritoryApplicable" id="TerritoryApplicable" value="<?php echo $TerritoryApplicable ?>" />
									<input type="hidden" name="HeadquarterApplicable" id="HeadquarterApplicable" value="<?php echo $HeadquarterApplicable ?>" />
									
									<input type="hidden" name="LoggedINRegionRecID" id="LoggedINRegionRecID" value="<?php echo $RegionRecID; ?>" />
									<input type="hidden" name="LoggedINTerritoryRecID" id="LoggedINTerritoryRecID" value="<?php echo $TerritoryRecID; ?>" />
									<input type="hidden" name="LoggedINHeadquarterRecID" id="LoggedINHeadquarterRecID" value="<?php echo $HeadquarterRecID; ?>" />
									
									
										
									
									</form>
							
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onClick="window.location='../RetailSale/RetailSaleView.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
				<div class="card-block" style="padding-top:2%">		
				<div class="col-md-3">
				<label class="control-label-sm" for="Month"> Month :</label>
				<input type="text" class="form-control form-control" id="Month" name="Month" 
				readonly="readonly" value="<?php echo $MonthName;?>"
				 >	
				 <br/>
				 <button type="submit"  name="backbtn" id="backbtn" class="btn btn-outline-secondary btn-sm" 
						onclick="location.href='RetailSaleView.php'";  >Back</button>
						
				 <button type="submit"  name="postBtn" id="postBtn" <?php if($RegionApplicable==0 && $TerritoryApplicable==0 && $HeadquarterApplicable==0){?>class="btn btn-outline-danger btn-sm" <?php }else{?> class="btn btn-outline-secondary btn-sm" disabled="disabled" <?php }?> form="RetailSalePostPage"  onClick="return ConfirmBoxMonthMsg();"><i class="fa fa-lock">&nbsp;Month Close</i></button>
				 </div>
			</div>
		</div>
<?php 
include('../../common/footer.php');
?>



<script>
$(document).ready(function() {
	

var Month					= document.getElementById('Month').value.trim();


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


</script>
<script type="text/javascript" src="../../js/custom/RetailSale.js"></script>