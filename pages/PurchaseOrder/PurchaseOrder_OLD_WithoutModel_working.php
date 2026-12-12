<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$PurchaseOrderRecID	= $_GET['PurchaseOrderRecID'];


if($PurchaseOrderTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ProductRecID = '';
$CompanyRecID = 0;
$Array1[]='';
$valid=0;
$PSRecID=0;


	$SelectPurchaseOrderQry	= $pdo->prepare("SELECT poh.TrsDate,poh.TrsYearRef,poh.TrsNo,c.CustomerName,d.DistributorName 
											FROM purchaseorderheader poh
											LEFT JOIN customer c ON c.RecID=poh.CustomerRecID
											LEFT JOIN distributor d ON d.RecID=poh.DistributorRecID
											 WHERE poh.RecID=:PurchaseOrderRecID");
	$SelectPurchaseOrderQry->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
	$SelectPurchaseOrderQry->execute();
	$SelectPurchaseOrderQryDS	= $SelectPurchaseOrderQry->fetch();
	$TrsDate					= convertdateto($SelectPurchaseOrderQryDS['TrsDate']);
	$TrsYearRef					= $SelectPurchaseOrderQryDS['TrsYearRef'];
	$TrsNox						= $SelectPurchaseOrderQryDS['TrsNo'];
	
	$TrsNo = $TrsYearRef.'/'.$TrsNox;
	$CustomerName				= $SelectPurchaseOrderQryDS['CustomerName'];
	$DistributorName			= $SelectPurchaseOrderQryDS['DistributorName'];
	

	
if(isset($_POST['save']))
{
	$CheckPOCount = "SELECT count(*) as COUNT FROM purchaseorderchild WHERE POHeaderRecID=:PurchaseOrderRecID";
	$CheckPOCountQry = $pdo->prepare($CheckPOCount);
	$CheckPOCountQry->bindValue('PurchaseOrderRecID', $PurchaseOrderRecID);
	$CheckPOCountQry->execute();
	$CheckPOCountQryDS	= $CheckPOCountQry->fetchAll();
	foreach($CheckPOCountQryDS as $row)
	{
		$RecordCount			= $row['COUNT'];
	}
	
	if($RecordCount<=0)
	{
	$Error="Enter atleast one Record";
	}
	else
	{
			if(!headers_sent())
			 { 
			   header("Location:PurchaseOrderView.php");
			 }
			else
			 {
			  echo "<script>window.location.href='PurchaseOrderView.php';</script>";
			 }		
	
	}

}

if(isset($_POST['Add']))
{
$valid=1;
//$packsizelbl='';
$ProductSegmentText 	 = $_POST['ProductSegmentText'];
$ProductRecID 	 		= $_POST['productrecid'];
$ProductCodeText 		= $_POST['ProductCodeText'];
$packsizelbl 	 		= $_POST['packsizelblHdn'];
$listpricelbl	 		= $_POST['listpricelblHdn'];
$Quantity				= $_POST['Quantity'];
$DiscountPer	 		= $_POST['DiscountPer'];
$Rate			 		= $_POST['Rate'];
$GSTPer			 		= $_POST['GSTPer'];
$rateinclusiveofgstlbl	= $_POST['rateinclusiveofgstlblHdn'];
$amountlbl				= $_POST['amountlblHdn'];
$Remark					= $_POST['Remark'];
$DiscountAmt			= $_POST['DiscountAmt'];
$GSTAmt					= $_POST['GSTAmt'];

$packsizerecid			= $_POST['packsizerecid'];

$PackSizeRecID=$packsizerecid;
	$SelectProductSegmentRecID = "SELECT RecID FROM productsegment WHERE ProductSegment=:ProductSegmentText";
	$SelectProductSegmentRecIDQry = $pdo->prepare($SelectProductSegmentRecID);
	$SelectProductSegmentRecIDQry->bindValue('ProductSegmentText', $ProductSegmentText);
	$SelectProductSegmentRecIDQry->execute();
	$SelectProductSegmentRecIDQryDS	= $SelectProductSegmentRecIDQry->fetchAll();
	foreach($SelectProductSegmentRecIDQryDS as $row)
	{
		$ProductSegmentRecID			= $row['RecID'];
	}
	
	$SelectSegmentCount = "SELECT count(*) as SegmentCount FROM productsegment WHERE ProductSegment=:ProductSegmentText ";
	$SelectSegmentCountQry = $pdo->prepare($SelectSegmentCount);
	$SelectSegmentCountQry->bindValue('ProductSegmentText', $ProductSegmentText);
	$SelectSegmentCountQry->execute();
	$SelectSegmentCountQryDS	= $SelectSegmentCountQry->fetchAll();
	foreach($SelectSegmentCountQryDS as $row)
	{
		$SegmentCount			= $row['SegmentCount'];
	}
	
	if($SegmentCount<=0)
	{
		$Error= "Invalid Product Segment! ";
		$valid=0;
	}
	
	$SelectProductCodeCount = "SELECT count(*) as ProductCodeCount FROM product_packsize_ch WHERE ProductCode=:ProductCodeText ";
	$SelectProductCodeCountQry = $pdo->prepare($SelectProductCodeCount);
	$SelectProductCodeCountQry->bindValue('ProductCodeText', $ProductCodeText);
	$SelectProductCodeCountQry->execute();
	$SelectProductCodeCountQryDS	= $SelectProductCodeCountQry->fetchAll();
	foreach($SelectProductCodeCountQryDS as $row)
	{
		$ProductCodeCount			= $row['ProductCodeCount'];
	}
	
	if($ProductCodeCount<=0)
	{
		$Error= "Invalid Product Code! ";
		$valid=0;
	}
	
/*	$SelectProductRecID = "SELECT RecID FROM product WHERE ProductName=:ProductText";
	$SelectProductRecIDQry = $pdo->prepare($SelectProductRecID);
	$SelectProductRecIDQry->bindValue('ProductText', $ProductText);
	$SelectProductRecIDQry->execute();
	$SelectProductRecIDQryDS	= $SelectProductRecIDQry->fetchAll();
	foreach($SelectProductRecIDQryDS as $row)
	{
		$ProductRecID			= $row['RecID'];
	}*/
	
	/*$SelectPackSizeRecID = "SELECT RecID FROM product_packsize_ch WHERE Re=:packsizelbl";
	$SelectPackSizeRecIDQry = $pdo->prepare($SelectPackSizeRecID);
	$SelectPackSizeRecIDQry->bindValue('packsizelbl', $packsizelbl);
	$SelectPackSizeRecIDQry->execute();
	$SelectPackSizeRecIDQryDS	= $SelectPackSizeRecIDQry->fetchAll();
	foreach($SelectPackSizeRecIDQryDS as $row)
	{
		$PackSizeRecID			= $row['RecID'];
	}*/
	
	//$PackSizeRecID=0;
		/*
			$UniquenessCheck	= checkDouubleDuplicate('product_segment_packsize_ch','ProductSegmentRecID','PacksizeRecID',$ProductSegmentRecID,$PackSizeRecID,'ProductSegmentRecID',-1);
		*/
		
			/*	if($UniquenessCheck==TRUE)
				{
					$Error = "Product Pack Size already present";
					$valid=0;
				}
				else
				{
				
		*/
		
	$SelectPackSizeCount = "SELECT count(*) as ChildCount FROM purchaseorderchild WHERE ProductPacksizeRecID=:packsizerecid AND POHeaderRecID=:PurchaseOrderRecID AND Rate=:Rate ";
	$SelectPackSizeCountQry = $pdo->prepare($SelectPackSizeCount);
	$SelectPackSizeCountQry->bindValue('packsizerecid', $packsizerecid);
	$SelectPackSizeCountQry->bindValue('Rate', $Rate);
	$SelectPackSizeCountQry->bindValue('PurchaseOrderRecID', $PurchaseOrderRecID);
	$SelectPackSizeCountQry->execute();
	$SelectPackSizeCountQryDS	= $SelectPackSizeCountQry->fetchAll();
	foreach($SelectPackSizeCountQryDS as $row)
	{
		$ChildCount			= $row['ChildCount'];
	}
	
	if($ChildCount>0)
	{
		$Error= "Product Code with same Rate Already Entered! ";
		$valid=0;
	}
	
	if($valid!=0)
	{
	
	
						$insert_query="INSERT INTO purchaseorderchild(POHeaderRecID,ProductSegmentRecID,ProductRecID,ProductPacksizeRecID,ListPrice,Quantity,DiscountPercentage,Rate,GSTPercentage,
																		RateInclusiveGST,Amount,Remark,DiscountAmount,GSTAmount) VALUES(:PurchaseOrderRecID,:ProductSegmentRecID,:ProductRecID,:PackSizeRecID,:listpricelbl,:Quantity,:DiscountPer,:Rate,:GSTPer,:rateinclusiveofgstlbl,:amountlbl,:Remark,:DiscountAmt,:GSTAmt)";
						
						$iq = $pdo->prepare($insert_query);
						$iq->bindValue('PurchaseOrderRecID', $PurchaseOrderRecID);
						$iq->bindValue('ProductSegmentRecID', $ProductSegmentRecID);
						$iq->bindValue('ProductRecID', $ProductRecID);
						$iq->bindValue('PackSizeRecID', $packsizerecid);
						$iq->bindValue('listpricelbl', $listpricelbl);
						$iq->bindValue('Quantity', $Quantity);
						$iq->bindValue('DiscountPer', $DiscountPer);
						$iq->bindValue('Rate', $Rate);
						$iq->bindValue('GSTPer', $GSTPer);
						$iq->bindValue('rateinclusiveofgstlbl', $rateinclusiveofgstlbl);
						$iq->bindValue('amountlbl', $amountlbl);
						$iq->bindValue('Remark', $Remark);
						$iq->bindValue('DiscountAmt', $DiscountAmt);
						$iq->bindValue('GSTAmt', $GSTAmt);
						$iq->execute();
						
				
						
					if(!headers_sent())	
					{
						header("Location:PurchaseOrderChild.php?PurchaseOrderRecID=$PurchaseOrderRecID&Edit=$Edit");
					}
					else
					{
						echo "<script>window.location.href='PurchaseOrderChild.php?PurchaseOrderRecID=$PurchaseOrderRecID&Edit=$Edit';</script>";
					}
			//	}
	}
}




if(isset($_POST['PurchaseOrderDetails']))
{
	$PurchaseOrderDetails	= $_POST['PurchaseOrderDetails'];
	$valid=1;
	if($PurchaseOrderDetails!='')
	{
		foreach($PurchaseOrderDetails as $key=>$obj)
		{
			$updateProductSegment		= $obj['ProductSegmentTxt'];
			$updatedProductName 		= $obj['ProductNameTxtHdn'];
			$updatedProductCode 		= $obj['ProductCodeTxt'];
			$updatedPackSize 			= $obj['PackSizeTxtHdn'];
			$updatedListPrice 			= $obj['ListPriceTxtHdn'];
			$updatedQuantity 			= $obj['QuantityTxt'];
			$updatedDiscountPercentage 	= $obj['DiscountPercentageTxt'];
			$updatedDiscountAmt			= $obj['DiscountAmtTxt'];
			$updatedRate			 	= $obj['RateTxt'];
			$updatedGSTPercentage	 	= $obj['GSTPercentageTxt'];
			$updatedGSTAmt				= $obj['GSTAmtTxt'];
			$updatedRateInclusiveGST 	= $obj['RateInclusiveGSTTxtHdn'];
			$updatedAmount			 	= $obj['AmountTxtHdn'];
			$updatedRemark			 	= $obj['RemarkTxt'];
			
			
			$SelectSegmentCount = "SELECT count(*) as SegmentCount FROM productsegment WHERE ProductSegment=:updateProductSegment ";
			$SelectSegmentCountQry = $pdo->prepare($SelectSegmentCount);
			$SelectSegmentCountQry->bindValue('updateProductSegment', $updateProductSegment);
			$SelectSegmentCountQry->execute();
			$SelectSegmentCountQryDS	= $SelectSegmentCountQry->fetchAll();
			foreach($SelectSegmentCountQryDS as $row)
			{
				$SegmentCount			= $row['SegmentCount'];
			}
			
			if($SegmentCount<=0)
			{
				$Error= "Invalid Product Segment! ";
				$valid=0;
			}
			
			$SelectProductCodeCount = "SELECT count(*) as ProductCodeCount FROM product_packsize_ch WHERE ProductCode=:updatedProductCode ";
			$SelectProductCodeCountQry = $pdo->prepare($SelectProductCodeCount);
			$SelectProductCodeCountQry->bindValue('updatedProductCode', $updatedProductCode);
			$SelectProductCodeCountQry->execute();
			$SelectProductCodeCountQryDS	= $SelectProductCodeCountQry->fetchAll();
			foreach($SelectProductCodeCountQryDS as $row)
			{
				$ProductCodeCount			= $row['ProductCodeCount'];
			}
			
			if($ProductCodeCount<=0)
			{
				$Error= "Invalid Product Code! ";
				$valid=0;
			}
			
			$SelectProductSegmentRecID = "SELECT RecID FROM productsegment WHERE ProductSegment=:updateProductSegment";
			$SelectProductSegmentRecIDQry = $pdo->prepare($SelectProductSegmentRecID);
			$SelectProductSegmentRecIDQry->bindValue('updateProductSegment', $updateProductSegment);
			$SelectProductSegmentRecIDQry->execute();
			$SelectProductSegmentRecIDQryDS	= $SelectProductSegmentRecIDQry->fetchAll();
			foreach($SelectProductSegmentRecIDQryDS as $row)
			{
				$ProductSegmentRecID			= $row['RecID'];
			}
			$SelectProductRecID = "SELECT RecID FROM product WHERE ProductName=:updatedProductName";
			$SelectProductRecIDQry = $pdo->prepare($SelectProductRecID);
			$SelectProductRecIDQry->bindValue('updatedProductName', $updatedProductName);
			$SelectProductRecIDQry->execute();
			$SelectProductRecIDQryDS	= $SelectProductRecIDQry->fetchAll();
			foreach($SelectProductRecIDQryDS as $row)
			{
				$ProductRecID			= $row['RecID'];
			}
			
			$SelectPackSizeRecID = "SELECT RecID FROM product_packsize_ch WHERE ProductCode=:updatedProductCode";
			$SelectPackSizeRecIDQry = $pdo->prepare($SelectPackSizeRecID);
			$SelectPackSizeRecIDQry->bindValue('updatedProductCode', $updatedProductCode);
			$SelectPackSizeRecIDQry->execute();
			$SelectPackSizeRecIDQryDS	= $SelectPackSizeRecIDQry->fetchAll();
			foreach($SelectPackSizeRecIDQryDS as $row)
			{
				$PackSizeRecID			= $row['RecID'];
			}
			//$PackSizeRecID=0;
			
			/*$UniquenessCheck	= checkDouubleDuplicate('product_segment_packsize_ch','ProductSegmentRecID','PacksizeRecID',$ProductSegmentRecID,$updatedPackSize,'RecID',$key);
			
			if($UniquenessCheck==TRUE)
			{
				$Error = "Product Pack Size already present";
				$valid=0;
			}
			else
			{*/
			
			if(isset($obj['deletebutton']))
			{
				//check if rights assigned				
				$DeleteRecord	= $pdo->prepare("DELETE FROM purchaseorderchild WHERE RecID=:key");
				$DeleteRecord->bindValue('key',$key);
				$DeleteRecord->execute();
			}
																		
				if(isset($obj['savebutton']))
				{
					if($valid!=0)
					{
				
					$UpdateRecord = $pdo->prepare("UPDATE purchaseorderchild SET ProductSegmentRecID=:ProductSegmentRecID,ProductRecID=:ProductRecID,ProductPacksizeRecID=:PackSizeRecID,ListPrice=:updatedListPrice,
													Quantity=:updatedQuantity,DiscountPercentage=:updatedDiscountPercentage,Rate=:updatedRate,GSTPercentage=:updatedGSTPercentage,
													RateInclusiveGST=:updatedRateInclusiveGST,Amount=:updatedAmount,Remark=:updatedRemark,GSTAmount=:updatedGSTAmt,DiscountAmount=:updatedDiscountAmt
													 WHERE RecID=:key ");
					$UpdateRecord->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
					$UpdateRecord->bindValue('ProductRecID',$ProductRecID);
					$UpdateRecord->bindValue('PackSizeRecID',$PackSizeRecID);
					$UpdateRecord->bindValue('updatedListPrice',$updatedListPrice);
					$UpdateRecord->bindValue('updatedQuantity',$updatedQuantity);
					$UpdateRecord->bindValue('updatedDiscountPercentage',$updatedDiscountPercentage);
					$UpdateRecord->bindValue('updatedRate',$updatedRate);
					$UpdateRecord->bindValue('updatedGSTPercentage',$updatedGSTPercentage);
					$UpdateRecord->bindValue('updatedRateInclusiveGST',$updatedRateInclusiveGST);
					$UpdateRecord->bindValue('updatedAmount',$updatedAmount);
					$UpdateRecord->bindValue('updatedRemark',$updatedRemark);
					$UpdateRecord->bindValue('updatedGSTAmt',$updatedGSTAmt);
					$UpdateRecord->bindValue('updatedDiscountAmt',$updatedDiscountAmt);
					$UpdateRecord->bindValue('key',$key);
					$UpdateRecord->execute();
					}
				}
			//}
		}
	}
}

if(isset($_POST['Back']))
{
			if(!headers_sent())	
			{
				header("Location:PurchaseOrderNewEdit.php?PurchaseOrderRecID=$PurchaseOrderRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='PurchaseOrderNewEdit.php?PurchaseOrderRecID=$PurchaseOrderRecID&Edit=$Edit';</script>";
			}
}

include('../../common/navigationbar.php');
?>

<script type="text/javascript">



</script>

<Body style="min-width:500px;">
<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Transaction</li>
	<li class="breadcrumb-item"><a href="../PurchaseOrder/PurchaseOrderView.php">Purchase Order</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-list-alt"></i><strong class="h5"> Purchase Order </strong>
				<div class="card-actions">
					<button onClick="window.location='../PurchaseOrder/PurchaseOrderView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="PurchaseOrderChildForm" name="PurchaseOrderChildForm" method="post" action="PurchaseOrderChild.php?Edit=<?php echo $Edit;?>&PurchaseOrderRecID=<?php echo $PurchaseOrderRecID; ?>" enctype="multipart/form-data">
			
			<input type="hidden" name="PurchaseOrderRecID" id="PurchaseOrderRecID" value="<?php echo $PurchaseOrderRecID ?>" />
			<input type="hidden" name="Edit" id="Edit" value="<?php echo $Edit ?>" />
			
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
				<br/>
			<div class="col-md-12" style="padding-left:2%;">
		
		<div class="row" >
	<div class="col-sm-2">
		<div class="callout callout-info">
			<small class="text-muted">Trs Date</small>
			<br>
			<strong class="h5"><?php echo $TrsDate;?></strong>
			<div class="chart-wrapper">
				<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
			</div>
		</div>
	</div>
	<div class="col-sm-2" >
		<div class="callout callout-success">
			<small class="text-muted">Trs No</small>
			<br>
			<strong class="h5"><?php echo $TrsNo;?></strong>
			<div class="chart-wrapper">
			
			</div>
		</div>
	

							    
</div>
<?php if($DistributorName!='')
	{?>
<div class="col-sm-4">
		<div class="callout callout-warning">
			<small class="text-muted">Distributor</small>
			<br>
			<strong class="h5"><?php echo $DistributorName;?></strong>
			<div class="chart-wrapper">
				<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
			</div>
		</div>
	</div>
<?php }?>
	<?php if($CustomerName!='')
	{?>
	<div class="col-sm-4">
		<div class="callout callout-default">
			<small class="text-muted">Customer</small>
			<br>
			<strong class="h5"><?php echo $CustomerName;?></strong>
			<div class="chart-wrapper">
				<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
			</div>
		</div>
	</div>
	<?php }?>

			<br/>	
						<div class="col-md-12">
							<div class="form-group" align="center">
							<div >
								<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
								<thead>
								<tr>
								<th width="8%"  style="vertical-align:top">Product Segment<font style="color:#FF0000">*</font></th>
								<th width="8%" style="vertical-align:top">Product Code <font style="color:#FF0000">*</font></th>
								<th width="7%"  style="vertical-align:top">Product </th>
								<th width="3%" style="vertical-align:top">Packsize</th>
								<th width="5%" style="vertical-align:top">List Price</th>
								<th width="6%" style="vertical-align:top">Quantity <font style="color:#FF0000">*</font></th>
								<th width="6%" style="vertical-align:top">Discount %</th>
								<th width="6%" style="vertical-align:top">Rate <font style="color:#FF0000">*</font></th>
								<th width="6%" style="vertical-align:top">GST % </th>
								<th width="7%" style="vertical-align:top">Rate Inclusive of GST</th>
								<th width="5%" style="vertical-align:top">Amount</th>
								<th width="10%" style="vertical-align:top">Remark</th>
								<th width="8%"> </th>
								</tr>
								</thead>
								<tbody>
								<tr>
								<td align="center" >
								<input type="text" class="form-control " name="ProductSegmentText" id="ProductSegmentText"  autofocus  value="<?php //echo $ModalProductText;?>" list="ProductSegmentList"><!--auto1-->
													<datalist id="ProductSegmentList">
													<?php
													$SelectModalProductSegmentTxt = "SELECT DISTINCT ProductSegment FROM productsegment ";
							
													$SelectModalProductSegmentTxt.= " ORDER BY ProductSegment";
													$SelectModalProductSegmentQry = $pdo->prepare($SelectModalProductSegmentTxt);
		
													$SelectModalProductSegmentQry->execute();
													$SelectModalProductSegmentQryDS = $SelectModalProductSegmentQry->fetchAll();
													foreach($SelectModalProductSegmentQryDS as $mprow)
													{
														//$MPRecID		= $mprow['RecID'];
														$MPProductSegment	= $mprow['ProductSegment'];
													?>
													<option value="<?php echo htmlspecialchars($MPProductSegment);?>">
													<?php
													}
													?>
													</datalist>
								</td>
								
											
								<td align="center" >
								<input type="text" class="form-control" name="ProductCodeText" id="ProductCodeText" autocomplete="off" value="<?php //echo $ModalProductText;?>" 
													list="ProductCodeList">
													<datalist id="ProductCodeList">
													<?php
													$SelectProductCodeTxt = "SELECT DISTINCT ProductCode FROM product_packsize_ch 
																			  WHERE RecID NOT IN (SELECT ProductPacksizeRecID From purchaseorderchild 
																							 WHERE POHeaderRecID=:PurchaseOrderRecID) ";
							
													$SelectProductCodeTxt.= " ORDER BY ProductCode ";
													$SelectProductCodeQry = $pdo->prepare($SelectProductCodeTxt);
													$SelectProductCodeQry->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
													
													$SelectProductCodeQry->execute();
													$SelectProductCodeQryDS = $SelectProductCodeQry->fetchAll();
													foreach($SelectProductCodeQryDS as $mprow)
													{
														//$MPRecID		= $mprow['RecID'];
														$ProductCode	= $mprow['ProductCode'];
													?>
													<option value="<?php echo htmlspecialchars($ProductCode);?>">
													<?php
													}
													?>
													</datalist>
								</td>
								
								<!--<td align="center" >
								<input type="text" class="form-control" name="ProductText" id="ProductText"  autofocus  value="<?php //echo $ModalProductText;?>" list="ProductList">
													<datalist id="ProductList">
													<?php
												/*	$SelectModalProductTxt = "SELECT DISTINCT ProductName FROM product ";
							
													$SelectModalProductTxt.= " ORDER BY ProductName";
													$SelectModalProductQry = $pdo->prepare($SelectModalProductTxt);
		
													$SelectModalProductQry->execute();
													$SelectModalProductQryDS = $SelectModalProductQry->fetchAll();
													foreach($SelectModalProductQryDS as $mprow)
													{
														//$MPRecID		= $mprow['RecID'];
														$MPProductName	= $mprow['ProductName'];
													*/?>
													<option value="<?php //echo htmlspecialchars($MPProductName);?>">
													<?php
													//}
													?>
													</datalist>
								</td>-->
								
								<td align="center" >
								<label id="productlbl" name="productlbl" ></label>
								<input type="hidden" name="productlblHdn" id="productlblHdn">
								<input type="hidden" name="productrecid" id="productrecid" >
								</td>
								
								<td align="center" >
								<label id="packsizelbl" name="packsizelbl" ></label>
								<input type="hidden" name="packsizelblHdn" id="packsizelblHdn">
								<input type="hidden" name="packsizerecid" id="packsizerecid" >
								</td>
								
								<td align="center" >
								<label id="listpricelbl" name="listpricelbl" ></label>
								<input type="hidden" name="listpricelblHdn" id="listpricelblHdn">
								</td>
								
								<td align="center" >
								<input class="form-control" type="text" name="Quantity" id="Quantity"  onKeyPress="return onlyNumbers();"  onChange="return OnQuantityChange();">
								</td>
								
								<td align="center" >
								<input class="form-control" type="text" name="DiscountPer" id="DiscountPer" onChange="return OnDiscountPercentageChange();"   onKeyPress="return onlyNumbersDecimal();">
								<input type="hidden" name="DiscountAmt" id="DiscountAmt" >
								</td>
								
								<td align="center" >
								<input class="form-control" type="text" name="Rate" id="Rate" onChange="return OnRateChange();"   onKeyPress="return onlyNumbersDecimal();">
								</td>
								
								<td align="center" >
								<input class="form-control" type="text" name="GSTPer" id="GSTPer" onChange="return OnGSTPerChange();"  onKeyPress="return onlyNumbersDecimal();" >
								<input type="hidden" name="GSTAmt" id="GSTAmt" >
								</td>
								
								<td align="center" >
								<label id="rateinclusiveofgstlbl" name="rateinclusiveofgstlbl" ></label>
								<input type="hidden" name="rateinclusiveofgstlblHdn" id="rateinclusiveofgstlblHdn">
								</td>
								
								<td align="center" >
								<label id="amountlbl" name="amountlbl" ></label>
								<input type="hidden" name="amountlblHdn" id="amountlblHdn">
								</td>
								
								<td align="center" >
								<textarea class="form-control" id="Remark" name="Remark" placeholder="Remark"  rows="3"  ></textarea>
								</td>
								
								
								
								<td align="center">
								<button type="submit" class="btn btn-success btn-sm" name="Add" id="Add" value="Add" form="PurchaseOrderChildForm"
								<?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="return PurchaseOrderchildvalidation();" >Add
								</button>
								</td>
								</tr>
								<?php 
								
								$SelectPGPSDetails	= "SELECT poc.RecID,p.ProductName,pp.ProductCode,ps.PackSize,poc.ListPrice,poc.Quantity,poc.DiscountPercentage,poc.Rate,
														poc.GSTPercentage,poc.RateInclusiveGST,poc.Amount,poc.Remark,DiscountAmount,GSTAmount,pseg.ProductSegment
													   FROM purchaseorderchild poc
													   LEFT JOIN product p ON p.RecID=poc.ProductRecID
													   
													   LEFT JOIN product_packsize_ch pp ON pp.RecID=poc.ProductPacksizeRecID
													   LEFT JOIN pack_size ps ON ps.RecID=pp.PackSizeRecID
													   LEFT JOIN productsegment pseg ON pseg.RecID=poc.ProductSegmentRecID
													   WHERE poc.POHeaderRecID=$PurchaseOrderRecID";
								$SelectPGPSDetailsQry = $pdo->prepare($SelectPGPSDetails);
								$SelectPGPSDetailsQry->execute();
								$SelectPGPSDetailsQryDS	= $SelectPGPSDetailsQry->fetchAll();
								$SrNo=1;
								foreach($SelectPGPSDetailsQryDS as $row3)
								{
								$RecID				= $row3['RecID'];
								$ProductName		= $row3['ProductName'];
								$ProductCode		= $row3['ProductCode'];
								$PackSize			= $row3['PackSize'];
								$ListPrice			= $row3['ListPrice'];
								$Quantity			= $row3['Quantity'];
								$DiscountPercentage	= $row3['DiscountPercentage'];
								$Rate				= $row3['Rate'];
								$GSTPercentage		= $row3['GSTPercentage'];
								$RateInclusiveGST	= $row3['RateInclusiveGST'];
								$Amount				= $row3['Amount'];
								$Remark				= $row3['Remark'];
								$DiscountAmt		= $row3['DiscountAmount'];
								$GSTAmt				= $row3['GSTAmount'];
								$ProductSegment		= $row3['ProductSegment'];
								
								
								
								
								?>
								<tr>
								
									<td id="Viewtd" style="text-align:center" width="10%">
									
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductSegment]"  
									id="<?php echo "ProductSegment".$SrNo?>"   ><?php echo $ProductSegment; ?></label>
									

									<input type="text" class="form-control" name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductSegmentTxt]"  id="<?php echo "ProductSegmentTxt".$SrNo?>"  value="<?php echo $ProductSegment;?>" list="ProductSegmentList" style="display:none;" onChange="return ProductSegmentChange(<?php echo $SrNo ?>);" >
										<datalist id="ProductSegmentList">
										<?php
										$SelectModalProductSegTxt = "SELECT DISTINCT ProductSegment FROM productsegment ";
				
										$SelectModalProductSegTxt.= " ORDER BY ProductSegment";
										$SelectModalProductSegQry = $pdo->prepare($SelectModalProductSegTxt);

										$SelectModalProductSegQry->execute();
										$SelectModalProductSegQryDS = $SelectModalProductSegQry->fetchAll();
										foreach($SelectModalProductSegQryDS as $mprow)
										{
											//$MPRecID		= $mprow['RecID'];
											$MPProductSegment	= $mprow['ProductSegment'];
										?>
										<option value="<?php echo htmlspecialchars($MPProductSegment);?>">
										<?php
										}
										?>
										</datalist><label name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductSegmentStar]"  
									id="<?php echo "ProductSegmentStar".$SrNo?>" style="display:none; color:#FF0000">*</label> 
									</td>
			
									
									
									<td id="Viewtd" style="text-align:center" width="10%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductCode]"  
									id="<?php echo "ProductCode".$SrNo?>"   ><?php echo $ProductCode; ?></label>
									
									<input type="text" class="form-control" name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductCodeTxt]"  id="<?php echo "ProductCodeTxt".$SrNo?>"  value="<?php echo $ProductCode;?>" list="ProductCodeList" style="display:none;" onChange="return ProductCodeChange(<?php echo $SrNo ?>);">
										<datalist id="ProductCodeList">
										<?php
										$SelectProductCodeTxt = "SELECT DISTINCT ProductCode FROM product_packsize_ch 
																  WHERE RecID NOT IN (SELECT ProductPacksizeRecID From purchaseorderchild 
																							 WHERE POHeaderRecID=:PurchaseOrderRecID) ";
				
										$SelectProductCodeTxt.= " ORDER BY ProductCode ";
										$SelectProductCodeQry = $pdo->prepare($SelectProductCodeTxt);
										$SelectProductCodeQry->bindValue('PurchaseOrderRecID',$PurchaseOrderRecID);
										
										$SelectProductCodeQry->execute();
										$SelectProductCodeQryDS = $SelectProductCodeQry->fetchAll();
										foreach($SelectProductCodeQryDS as $mprow)
										{
											//$MPRecID		= $mprow['RecID'];
											$ProductCode	= $mprow['ProductCode'];
										?>
										<option value="<?php echo htmlspecialchars($ProductCode);?>">
										<?php
										}
										?>
										</datalist>
										<label name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductCodeStar]"  
									id="<?php echo "ProductCodeStar".$SrNo?>" style="display:none; color:#FF0000">*</label> 
									</td>
									
									<!--<td id="Viewtd" style="text-align:center" width="14%">
									<label name="PurchaseOrderDetails[<?php //echo $RecID ?>][ProductName]"  
									id="<?php //echo "ProductName".$SrNo?>"   ><?php // echo $ProductName; ?></label>
									

									<input type="text" class="form-control" name="PurchaseOrderDetails[<?php //echo $RecID ?>][ProductNameTxt]"  id="<?php //echo "ProductNameTxt".$SrNo?>"  value="<?php //echo $ProductName;?>" list="ProductList" style="display:none;" onChange="return ProductNameChange(<?php //echo $SrNo ?>);" >
										<datalist id="ProductList">
										<?php
										/*$SelectModalProductTxt = "SELECT DISTINCT ProductName FROM product ";
				
										$SelectModalProductTxt.= " ORDER BY ProductName";
										$SelectModalProductQry = $pdo->prepare($SelectModalProductTxt);

										$SelectModalProductQry->execute();
										$SelectModalProductQryDS = $SelectModalProductQry->fetchAll();
										foreach($SelectModalProductQryDS as $mprow)
										{
											//$MPRecID		= $mprow['RecID'];
											$MPProductName	= $mprow['ProductName'];
										*/
										?>
										<option value="<?php //echo htmlspecialchars($MPProductName);?>">
										<?php
										//}
										?>
										</datalist><label name="PurchaseOrderDetails[<?php //echo $RecID ?>][ProductNameStar]"  
									id="<?php //echo "ProductNameStar".$SrNo?>" style="display:none; color:#FF0000">*</label> 
									</td>-->
									
									<td id="Viewtd" style="text-align:center" width="5%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductName]"  
									id="<?php echo "ProductName".$SrNo?>"   ><?php echo $ProductName; ?></label>
									
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductTxt]"  
									id="<?php echo "ProductTxt".$SrNo?>"  style="display:none;" ><?php echo $ProductName; ?></label>
									
									<input type="hidden" name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductNameTxtHdn]"  
									id="<?php echo "ProductNameTxtHdn".$SrNo?>" value="<?php echo $ProductName ?>"  style="display:none;" >
									
									</td>
									
									
									<td id="Viewtd" style="text-align:center" width="4%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][PackSize]"  
									id="<?php echo "PackSize".$SrNo?>"   ><?php echo $PackSize; ?></label>
									
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][PackSizeTxt]"  
									id="<?php echo "PackSizeTxt".$SrNo?>"  style="display:none;" ><?php echo $PackSize; ?></label>
									
									<input type="hidden" name="PurchaseOrderDetails[<?php echo $RecID ?>][PackSizeTxtHdn]"  
									id="<?php echo "PackSizeTxtHdn".$SrNo?>" value="<?php echo $PackSize ?>"  style="display:none;" >
									
									</td>
									
									<td id="Viewtd" style="text-align:center" width="7%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][ListPrice]"  
									id="<?php echo "ListPrice".$SrNo?>"   ><?php echo $ListPrice; ?></label>
									
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][ListPriceTxt]"  
									id="<?php echo "ListPriceTxt".$SrNo?>"  style="display:none;" ><?php echo $ListPrice; ?></label>
									
									<input type="hidden" name="PurchaseOrderDetails[<?php echo $RecID ?>][ListPriceTxtHdn]"  
									id="<?php echo "ListPriceTxtHdn".$SrNo?>" value="<?php echo $ListPrice ?>"  style="display:none;" >
									</td>
									
									<td id="Viewtd" style="text-align:center" width="6%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][Quantity]"  
									id="<?php echo "Quantity".$SrNo?>"   ><?php echo $Quantity; ?></label>
									<input type="text" class="form-control" name="PurchaseOrderDetails[<?php echo $RecID ?>][QuantityTxt]"  
									id="<?php echo "QuantityTxt".$SrNo?>" value="<?php echo $Quantity ?>"  style="display:none;" onChange="return OnQuantityEditChange(<?php echo $SrNo; ?>);" onKeyPress="return onlyNumbers();" >
									
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][QuantityStar]"  
									id="<?php echo "QuantityStar".$SrNo?>" style="display:none; color:#FF0000">*</label> 
									</td>
									
									<td id="Viewtd" style="text-align:center" width="7%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][DiscountPercentage]"  
									id="<?php echo "DiscountPercentage".$SrNo?>"   ><?php echo $DiscountPercentage; ?></label>
									<input type="text" class="form-control" name="PurchaseOrderDetails[<?php echo $RecID ?>][DiscountPercentageTxt]"  
									id="<?php echo "DiscountPercentageTxt".$SrNo?>" value="<?php echo $DiscountPercentage ?>" style="display:none;" onChange="return OnDiscountPercentageEditChange(<?php echo $SrNo; ?>);" onKeyPress="return onlyNumbersDecimal();" >
									
									
									
	
									<input type="hidden" name="PurchaseOrderDetails[<?php echo $RecID ?>][DiscountAmtTxt]"  
									id="<?php echo "DiscountAmtTxt".$SrNo?>"  style="display:none;" >
									
									<input type="hidden" name="PurchaseOrderDetails[<?php echo $RecID ?>][DiscountAmtTxtHdn]"  
									id="<?php echo "DiscountAmtTxtHdn".$SrNo?>" value="<?php echo $DiscountAmt ?>"  style="display:none;" >
									</td>
									
									<td id="Viewtd" style="text-align:center" width="8%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][Rate]"  
									id="<?php echo "Rate".$SrNo?>"   ><?php echo $Rate; ?></label>
									<input type="text" class="form-control" name="PurchaseOrderDetails[<?php echo $RecID ?>][RateTxt]"  
									id="<?php echo "RateTxt".$SrNo?>" value="<?php echo $Rate ?>" style="display:none;" onKeyPress="return onlyNumbersDecimal();" onChange="return OnRateEditChange(<?php echo $SrNo; ?>);" >
									
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][RateStar]"  
									id="<?php echo "RateStar".$SrNo?>" style="display:none; color:#FF0000">*</label> 
									</td>
									
									<td id="Viewtd" style="text-align:center" width="8%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][GSTPercentage]"  
									id="<?php echo "GSTPercentage".$SrNo?>"   ><?php echo $GSTPercentage; ?></label>
									<input type="text" class="form-control" name="PurchaseOrderDetails[<?php echo $RecID ?>][GSTPercentageTxt]"  
									id="<?php echo "GSTPercentageTxt".$SrNo?>" value="<?php echo $GSTPercentage ?>" style="display:none;" onKeyPress="return onlyNumbersDecimal();" onChange="return OnGSTPerEditChange(<?php echo $SrNo; ?>);" >
									
									<!--<label name="PurchaseOrderDetails[<?php //echo $RecID ?>][GSTPercentageStar]"  
									id="<?php //echo "GSTPercentageStar".$SrNo?>" style="display:none; color:#FF0000">*</label>--> 
									
									
									
									<input type="hidden" name="PurchaseOrderDetails[<?php echo $RecID ?>][GSTAmtTxt]"  
									id="<?php echo "GSTAmtTxt".$SrNo?>"  style="display:none;" >
									
									<input type="hidden" name="PurchaseOrderDetails[<?php echo $RecID ?>][GSTAmtTxtHdn]"  
									id="<?php echo "GSTAmtTxtHdn".$SrNo?>" value="<?php echo $GSTAmt ?>"  style="display:none;" >
									</td>
									
									<td id="Viewtd" style="text-align:center" width="8%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][RateInclusiveGST]"  
									id="<?php echo "RateInclusiveGST".$SrNo?>"   ><?php echo $RateInclusiveGST; ?></label>
									
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][RateInclusiveGSTTxt]"  
									id="<?php echo "RateInclusiveGSTTxt".$SrNo?>"  style="display:none;" ><?php echo $RateInclusiveGST; ?></label>
									
									<input type="hidden" name="PurchaseOrderDetails[<?php echo $RecID ?>][RateInclusiveGSTTxtHdn]"  
									id="<?php echo "RateInclusiveGSTTxtHdn".$SrNo?>" value="<?php echo $RateInclusiveGST ?>"  style="display:none;" >
									
									</td>
									
									<td id="Viewtd" style="text-align:center" width="9%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][Amount]"  
									id="<?php echo "Amount".$SrNo?>"   ><?php echo $Amount; ?></label>
									
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][AmountTxt]"  
									id="<?php echo "AmountTxt".$SrNo?>"  style="display:none;"  ><?php echo $Amount; ?></label>
									
									<input type="hidden" name="PurchaseOrderDetails[<?php echo $RecID ?>][AmountTxtHdn]"  
									id="<?php echo "AmountTxtHdn".$SrNo?>" value="<?php echo $Amount ?>"  style="display:none;" >
									</td>
									
									<td id="Viewtd" style="text-align:center" width="9%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][Remark]"  
									id="<?php echo "Remark".$SrNo?>"   ><?php echo $Remark; ?></label>
									<textarea class="form-control" name="PurchaseOrderDetails[<?php echo $RecID ?>][RemarkTxt]"  
									id="<?php echo "RemarkTxt".$SrNo?>" style="display:none;"  rows="3"  ><?php echo $Remark ?></textarea>
									</td>
									
									<td id="Viewtd" style="text-align:center"  width="12%">											
									
									
									<button type="submit"  name="PurchaseOrderDetails[<?php echo $RecID ?>][savebutton]"  
									id="<?php echo "savebutton".$SrNo?>" 
									class="btn btn-outline-success btn-sm"  style="display:none;" onClick="return hideThisPurchaseOrderDetailsSaveButton(<?php echo $SrNo ?>);" >
									<span class="fa fa-check"></span> 
									</button>
								
									<button type="button" name="PurchaseOrderDetails[<?php echo $RecID ?>][cancelbutton]" 
									id="<?php echo "cancelbutton".$SrNo?>" 
									class="btn btn-outline-danger btn-sm"   style="display:none;" onClick="return CancelPurchaseOrderDetailsEdit(<?php echo $SrNo ?>);"
									 data-toggle="tooltip" data-placement="top" title="Cancel" >
									<span class="fa fa-remove" ></span>
									</button>&nbsp;
								
								
									<button type="button" name="PurchaseOrderDetails[<?php echo $RecID ?>][editbutton]" 
									id="<?php echo "editbutton".$SrNo?>"
									 class="btn btn-outline-primary btn-sm" onClick="return editPurchaseOrderDetailschk(<?php echo $SrNo ?>);"  data-toggle="tooltip" 
									data-placement="top" title="Edit" <?php if($Edit==2){?> disabled="disabled" <?php }?>   >
									<i class="fa fa-pencil " ></i>
									</button>&nbsp;
									
									<button type="button" name="PurchaseOrderDetails[<?php echo $RecID ?>][deletebutton]" 
									id="<?php echo "deletebutton".$SrNo?>" <?php if($Edit==2){?> disabled="disabled" <?php }?>
									 class="btn btn-outline-danger btn-sm"  data-toggle="tooltip" data-placement="top" title="Delete"
									 <?php if($Edit==2){?>disabled="disabled"<?php } ?> onClick="ConfirmMainChildDelete(<?php echo $RecID ?>);" >
									<i class="fa fa-trash " ></i>
									</button>&nbsp;
									
								
									
									</td>
								</tr>
								<?php
								$SrNo++;
						
								}
								?>
								</tbody>
								</table>
								</div>
							</div>
							

							<div>&nbsp;</div>	
							
							<div class="form-group" align="center">
							<button type="submit" class="btn btn-secondary" name="Back" id="Back" value="Back" >Back
								</button>
								&nbsp;
								<button type="submit" class="btn btn-primary" name="save" id="save" value="Save"  ><i class="fa fa-check">&nbsp;</i>Save
								</button>
							</div>

						</div>
						
	
						
				</div>
			</div>
			</form>
		</div>
	</div>
</div>
<?php 
include('../../common/footer.php');
?>
<script type="text/javascript" src="../../js/custom/PurchaseOrder.js"></script>