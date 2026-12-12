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






if(isset($_POST['PurchaseOrderDetails']))
{
	$PurchaseOrderDetails	= $_POST['PurchaseOrderDetails'];
	$valid=1;
	if($PurchaseOrderDetails!='')
	{
		foreach($PurchaseOrderDetails as $key=>$obj)
		{
			/*$updateProductSegment		= $obj['ProductSegmentTxt'];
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
			}*/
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
																		
			/*	if(isset($obj['savebutton']))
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
				}*/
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
<style>


/* Important part */

.modal-dialog {
   position: absolute;
   top: 10px;
   right: 250px;
   bottom: 0;
   left: 0px;
   z-index: 10040;
   overflow-y: initial !important
}
.modal-body{
    height: 250px;
    overflow-y: auto;
}
</style>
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
	<div class="fadeIn">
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
	<div class="col-sm-12 " style="padding-right:15px; padding-top:3px;"> 
	
	<button type="button" <?php if($Edit!=2){?>class="btn btn-success btn-sm float-right " <?php }else{?> class="btn btn-outline-secondary btn-sm" disabled="disabled" <?php }?> name="AddnewBtn" id="AddnewBtn" data-toggle="modal" data-target="#largeModal" onClick="openModal();"><i class="fa fa-plus"></i>&nbsp; Add New</button>
	
	</div>
	<br/>
	
		<div class="modal fade" id="largeModal" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
				<div class="modal-dialog modal-lg" role="document" >
					<div class="modal-content" style="min-height:740px; width:1100px">
						<div class="modal-header">
							<h4 class="modal-title">Purchase Order</h4>
							<button type="button" name="ModalCloseBtn" id="ModalCloseBtn" class="close" data-dismiss="modal" aria-label="Close" onClick="OnModalClose();" >
								<span aria-hidden="true">X</span>
							</button>
						</div>
						<!-------------------------------------Body------------------------------>
						<div class="modal-body">
						<div class="row">
							<div class="col-md-12"  align="center">
							<div class="alert  alert-danger" id="adderrordiv" style="display:none"></div>
							<div class="alert  alert-success" id="addsuccessdiv" style="display:none"></div>
							</div>
							<br/>
							<div class="col-md-6">
						
							<div>
							<label>Product Segment<font style="color:#FF0000">*</font></label>
							<input type="text" class="form-control " tabindex="1" name="ProductSegmentText" id="ProductSegmentText"  autofocus  value="<?php //echo $ModalProductText;?>" list="ProductSegmentList"><!--auto1-->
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
							</div>
							<br/>
							<div>
							
							</div>
							
								<div>
								<label> Product - Packsize: </label>
								<input class="form-control" tabindex="3" type="text" name="productlbl" id="productlbl" readonly="readonly">
								<label id="productlbl" name="productlbl" ></label>
								
									<input type="hidden" name="productlblHdn" id="productlblHdn">
									<input type="hidden" name="productrecid" id="productrecid" >
								
								<input type="hidden" name="packsizelblHdn" id="packsizelblHdn">
								<input type="hidden" name="packsizerecid" id="packsizerecid" >
								</div>		
								
								
								<div>
								<label> Quantity: <font style="color:#FF0000">*</font></label>
								<input class="form-control" tabindex="5" type="text" name="QuantityTxt" id="QuantityTxt"  onKeyPress="return onlyNumbers();"  onChange="return OnQuantityChange();">
									
								</div>	
								<br/>
								<div>
								<label> Rate: <font style="color:#FF0000">*</font></label>
								<input class="form-control" tabindex="7" type="text" name="RateTxt" id="RateTxt" onChange="return OnRateChange();"   onKeyPress="return onlyNumbersDecimal();">
									
								</div>		
								
								<br/>
								<div>
								<label> Rate Inclusive Of GST : </label>
								<input type="text" tabindex="9" class="form-control" name="rateinclusiveofgstlbl" id="rateinclusiveofgstlbl" readonly="readonly">
								<label id="rateinclusiveofgstlbl" name="rateinclusiveofgstlbl" ></label>
								<input type="hidden" name="rateinclusiveofgstlblHdn" id="rateinclusiveofgstlblHdn">
									
								</div>	
								<br/>
								<div>
								<label> Remark : </label>
								<textarea class="form-control" id="Remark" name="Remark" placeholder="Remark"  rows="3" tabindex="11"  ></textarea>
								</div>				
							</div>
							
							
							
							<div class="col-md-6">
							<div>
							<label>Product Code<font style="color:#FF0000">*</font></label>
							<input type="text" tabindex="2" class="form-control" name="ProductCodeText" id="ProductCodeText" autocomplete="off" value="<?php //echo $ModalProductText;?>" 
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
							
							
							</div>
							<br/>
							<div>
							<label>List Price</label>
							<input class="form-control" tabindex="4" type="text" name="listpricelbl" id="listpricelbl" readonly="readonly">
							<!--<label id="listpricelbl" name="listpricelbl" ></label>-->
							<input type="hidden" name="listpricelblHdn" id="listpricelblHdn">
							</div>
							<br/>
								<div>
								<label> Discount % : </label>
								<input class="form-control" tabindex="6" type="text" name="DiscountPer" id="DiscountPer" onChange="return OnDiscountPercentageChange();"   onKeyPress="return onlyNumbersDecimal();">
								<input type="hidden" name="DiscountAmt" id="DiscountAmt" >
								</div>	
								
								<br/>
								<div>
								<label> GST % : </label>
								<input class="form-control" tabindex="8" type="text" name="GSTPer" id="GSTPer" onChange="return OnGSTPerChange();"  onKeyPress="return onlyNumbersDecimal();" >
								<input type="hidden" name="GSTAmt" id="GSTAmt" >
								</div>	
								
								<br/>
								<div>
								<label> Amount : </label>
								<input class="form-control" tabindex="10" type="text" name="amountlbl" id="amountlbl" readonly="readonly">
								<label id="amountlbl" name="amountlbl" ></label>
								<input type="hidden" name="amountlblHdn" id="amountlblHdn">
								</div>	
							
							</div>
							
							<div class="col-md-12" style="padding-top:15px;" align="center">
							<button type="button" class="btn btn-info btn-sm" name="Add" id="Add" value="Add" form="PurchaseOrderChildForm"
								<?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="SaveRecord('','',<?php echo $PurchaseOrderRecID;?>);"  >Save
								</button><!-- onClick="return PurchaseOrderchildvalidation();"-->
							</div>
							
							
							
							<div class="col-md-12"  >
							<br/>
							<table class="table table-striped table-bordered table-hover datatable" id="PurchaseOrderChildModal" cellpadding="0" cellspacing="0" >
								<thead>
								<tr>
								<th width="8%"  style="vertical-align:top">Product Segment</th>
								<th width="8%" style="vertical-align:top">Product Code</th>
								<th width="7%"  style="vertical-align:top">Product - Packsize</th>
								<th width="5%" style="vertical-align:top">List Price</th>
								<th width="6%" style="vertical-align:top">Quantity</th>
								<th width="6%" style="vertical-align:top">Discount %</th>
								<th width="6%" style="vertical-align:top">Rate</th>
								<th width="6%" style="vertical-align:top">GST % </th>
								<th width="7%" style="vertical-align:top">Rate Inclusive of GST</th>
								<th width="5%" style="vertical-align:top">Amount</th>
								<th width="10%" style="vertical-align:top">Remark</th>
								</tr>
								</thead>
								<tbody>
							
							
								</tbody>
								</table>
									
							</div>
							
							
						
						
						
						</div>
						</div>
					</div>
				</div>
		</div>
			<br/>	
			
			
			
			
						<div class="col-md-12">
							<div class="form-group" align="center">
							<div >
								<table class="table table-striped table-bordered table-hover datatable" id="PurchaseOrderChild" cellpadding="0" cellspacing="0" >
								<thead>
								<tr>
								<th width="9%"  style="vertical-align:top">Product Segment</th>
								<th width="8%" style="vertical-align:top">Prod. Code </th>
								<th width="8%"  style="vertical-align:top">Product - Packsize </th>
								<th width="5%" style="vertical-align:top">List Price</th>
								<th width="6%" style="vertical-align:top">Quantity </th>
								<th width="6%" style="vertical-align:top">Discount %</th>
								<th width="5%" style="vertical-align:top">Rate </th>
								<th width="5%" style="vertical-align:top">GST % </th>
								<th width="7%" style="vertical-align:top">Rate Inclusive of GST</th>
								<th width="4%" style="vertical-align:top">Amount</th>
								<th width="10%" style="vertical-align:top">Remark</th>
								<th width="9%"> </th>
								</tr>
								</thead>
								<tbody>
								
								<?php 
								
								$SelectPGPSDetails	= "SELECT poc.RecID,p.ProductName,pp.ProductCode,ps.PackSize,poc.ListPrice,poc.Quantity,poc.DiscountPercentage,poc.Rate,
														poc.GSTPercentage,poc.RateInclusiveGST,poc.Amount,poc.Remark,DiscountAmount,GSTAmount,pseg.ProductSegment,
														pp.RecID as PackSizeRecID,p.RecID as ProductRecID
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
								$ProductName		= $row3['ProductName'].' - '.$row3['PackSize'];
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
								$PackSizeRecID		= $row3['PackSizeRecID'];
								$ProductRecID		= $row3['ProductRecID'];
								
								
								?>
								<tr>
								
									<td id="Viewtd" style="text-align:center" width="10%">
									
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductSegment]"  
									id="<?php echo "ProductSegment".$SrNo?>"   ><?php echo $ProductSegment; ?></label>
									

									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductSegmentStar]"  
									id="<?php echo "ProductSegmentStar".$SrNo?>" style="display:none; color:#FF0000">*</label> 
									</td>
			
									
									
									<td id="Viewtd" style="text-align:center" width="10%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductCode]"  
									id="<?php echo "ProductCode".$SrNo?>"   ><?php echo $ProductCode; ?></label>
									
									
										<label name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductCodeStar]"  
									id="<?php echo "ProductCodeStar".$SrNo?>" style="display:none; color:#FF0000">*</label> 
									</td>
									
									
									
									<td id="Viewtd" style="text-align:center" width="5%">					
									<input type="hidden" name="productlblHdn" id="productlblHdn">
									<input type="hidden" name="productrecid" id="productrecid" >
								
								<input type="hidden" name="packsizelblHdn" id="packsizelblHdn">
								<input type="hidden" name="packsizerecid" id="packsizerecid" >
								
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductName]"  
									id="<?php echo "ProductName".$SrNo?>"   ><?php echo $ProductName; ?></label>

									
									</td>
									
									
									<!--<td id="Viewtd" style="text-align:center" width="4%">
									<label name="PurchaseOrderDetails[<?php //echo $RecID ?>][PackSize]"  
									id="<?php //echo "PackSize".$SrNo?>"   ><?php //echo $PackSize; ?></label>

									</td>-->
									
									<td id="Viewtd" style="text-align:center" width="7%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][ListPrice]"  
									id="<?php echo "ListPrice".$SrNo?>"   ><?php echo $ListPrice; ?></label>
									
									</td>
									
									<td id="Viewtd" style="text-align:center" width="6%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][Quantity]"  
									id="<?php echo "Quantity".$SrNo?>"   ><?php echo $Quantity; ?></label>
									
									</td>
									
									<td id="Viewtd" style="text-align:center" width="7%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][DiscountPercentage]"  
									id="<?php echo "DiscountPercentage".$SrNo?>"   ><?php echo $DiscountPercentage; ?></label>
									
									</td>
									
									<td id="Viewtd" style="text-align:center" width="8%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][Rate]"  
									id="<?php echo "Rate".$SrNo?>"   ><?php echo $Rate; ?></label>
									
									</td>
									
									<td id="Viewtd" style="text-align:center" width="8%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][GSTPercentage]"  
									id="<?php echo "GSTPercentage".$SrNo?>"   ><?php echo $GSTPercentage; ?></label>
									
									</td>
									
									<td id="Viewtd" style="text-align:center" width="8%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][RateInclusiveGST]"  
									id="<?php echo "RateInclusiveGST".$SrNo?>"   ><?php echo $RateInclusiveGST; ?></label>
									
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][RateInclusiveGSTTxt]"  
									id="<?php echo "RateInclusiveGSTTxt".$SrNo?>"  style="display:none;" ><?php echo $RateInclusiveGST; ?></label>

									
									</td>
									
									<td id="Viewtd" style="text-align:center" width="9%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][Amount]"  
									id="<?php echo "Amount".$SrNo?>"   ><?php echo $Amount; ?></label>
									
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][AmountTxt]"  
									id="<?php echo "AmountTxt".$SrNo?>"  style="display:none;"  ><?php echo $Amount; ?></label>
	
									</td>
									
									<td id="Viewtd" style="text-align:center" width="9%">
									<label name="PurchaseOrderDetails[<?php echo $RecID ?>][RemarkTxt]"  
									id="<?php echo "RemarkTxt".$SrNo?>"   ><?php echo $Remark; ?></label>
									
									</td>
									
									<td id="Viewtd" style="text-align:center; vertical-align:middle;"  width="12%">											
									
									
									<button type="submit"  name="PurchaseOrderDetails[<?php echo $RecID ?>][savebutton]"  
									id="<?php echo "savebutton".$SrNo?>" 
									class="btn btn-outline-success btn-sm"  style="display:none;" onClick="return hideThisPurchaseOrderDetailsSaveButton(<?php echo $SrNo ?>);" >
									<span class="fa fa-check"></span> 
									</button>
								
									<button type="button" name="PurchaseOrderDetails[<?php echo $RecID ?>][cancelbutton]" 
									id="<?php echo "cancelbutton".$SrNo?>" 
									class="btn btn-outline-danger btn-sm"   style="display:none; vertical-align:middle;" onClick="return CancelPurchaseOrderDetailsEdit(<?php echo $SrNo ?>);"
									 data-toggle="tooltip" data-placement="top" title="Cancel"  >
									<span class="fa fa-remove" ></span>
									</button>&nbsp;
								
								
									<button type="button" name="PurchaseOrderDetails[<?php echo $RecID ?>][editbutton]" 
									id="<?php echo "editbutton".$SrNo?>"
									 class="btn btn-outline-primary btn-sm" style="vertical-align:middle;" data-toggle="modal" data-target="<?php echo '#myEditModal'.$RecID;?>" data-placement="top" title="Edit" <?php if($Edit==2){?> disabled="disabled" <?php }?>   ><!--onClick="return editPurchaseOrderDetailschk(<?php //echo $SrNo ?>);"-->
									<i class="fa fa-pencil " ></i>
									</button>&nbsp;
									
									<button type="button" name="PurchaseOrderDetails[<?php echo $RecID ?>][deletebutton]" 
									id="<?php echo "deletebutton".$SrNo?>" <?php if($Edit==2){?> disabled="disabled" <?php }?>  style="vertical-align:middle;"
									 class="btn btn-outline-danger btn-sm"  data-toggle="tooltip" data-placement="top" title="Delete"
									 <?php if($Edit==2){?>disabled="disabled"<?php } ?> onClick="ConfirmMainChildDelete(<?php echo $RecID ?>);" >
									<i class="fa fa-trash " ></i>
									</button>&nbsp;
									
								
			<!----------------------------------------------EDIT MODAL----------------------------------------------------------------->
			<div class="modal fade" id="<?php echo 'myEditModal'.$RecID ?>" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" >
				<div class="modal-dialog modal-lg" role="document" >
					<div class="modal-content" style="min-height:740px; width:1100px">
						<div class="modal-header"  style="padding-top:2px;padding-bottom:2px;">
							<h4 class="modal-title">Purchase Order</h4>
							<button type="button" name="ModalCloseBtn" id="ModalCloseBtn" class="close" data-dismiss="modal" aria-label="Close" onClick="OnModalClose();" >
								<span aria-hidden="true">X</span>
							</button>
						</div>
						<!-------------------------------------Body------------------------------>
						<div class="modal-body">
						<div class="row">
							<div class="col-md-12"  >
							<div class="alert  alert-danger" id="<?php echo "editerrordiv".$SrNo?>" style="display:none"></div>
							<div class="alert  alert-success" id="<?php echo "editsuccessdiv".$SrNo?>" style="display:none"></div>
							</div>
							<br/>
							<div class="col-md-6">
						
							<div align="left">
							<label >Product Segment <font style="color:#FF0000">*</font></label>
							<input type="text" class="form-control" tabindex="12"  name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductSegmentText]"  id="<?php echo "ProductSegmentText".$SrNo?>"  value="<?php echo $ProductSegment;?>" list="ProductSegmentList"  onChange="return ProductSegmentChange(<?php echo $SrNo ?>);" >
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
										</datalist>
							</div>
							<br/>
							<div>
							
							</div>
							
								<div align="left">
								<label> Product - Packsize </label>
								<input class="form-control" tabindex="14" type="text" name="PurchaseOrderDetails[<?php echo $RecID ?>][productrecidHdn]" id="<?php echo "productrecidHdn".$SrNo?>" value="<?php echo $ProductName; ?>" readonly="readonly">
								
								<input class="form-control" type="hidden" name="PurchaseOrderDetails[<?php echo $RecID ?>][packsizerecid]" id="<?php echo "packsizerecid".$SrNo?>" value="<?php echo $PackSizeRecID; ?>" readonly="readonly">
								
								<input class="form-control" type="hidden" name="PurchaseOrderDetails[<?php echo $RecID ?>][productrecid]" id="<?php echo "productrecid".$SrNo?>" value="<?php echo $ProductRecID; ?>" >
								
								</div>		
								
								<br/>
								<div align="left">
								<label> Quantity <font style="color:#FF0000">*</font></label>
								<input class="form-control" tabindex="16" type="text" name="PurchaseOrderDetails[<?php echo $RecID ?>][QuantityTxt]" id="<?php echo "QuantityTxt".$SrNo?>"  onKeyPress="return onlyNumbers();"  onChange="return OnQuantityEditChange(<?php echo $SrNo ?>);" value="<?php echo $Quantity; ?>">

								</div>	
								<br/>
								<div align="left">
								<label> Rate <font style="color:#FF0000">*</font></label>
								<input class="form-control" tabindex="18" type="text" name="PurchaseOrderDetails[<?php echo $RecID ?>][RateTxt]" id="<?php echo "RateTxt".$SrNo?>" onChange="return OnRateEditChange(<?php echo $SrNo ?>);"   onKeyPress="return onlyNumbersDecimal();" value="<?php echo $Rate; ?>">								
								
								
								</div>		
								
								<br/>
								<div align="left">
								<label> Rate Inclusive Of GST  </label>
								<input type="text" tabindex="20" class="form-control" name="PurchaseOrderDetails[<?php echo $RecID ?>][rateinclusiveofgstlbl]" id="<?php echo "rateinclusiveofgstlbl".$SrNo?>" readonly="readonly" value="<?php echo $RateInclusiveGST; ?>">
							
									
								</div>	
								<br/>
								<div align="left">
								<label> Remark </label>
								<textarea class="form-control" id="<?php echo "Remark".$SrNo?>" name="PurchaseOrderDetails[<?php echo $RecID ?>][Remark]" placeholder="Remark"  rows="3"  ><?php echo $Remark; ?></textarea>
								
								</div>				
							</div>
							
							
							
							<div class="col-md-6">
							<div align="left">
							<label>Product Code <font style="color:#FF0000">*</font></label>
							<input type="text" class="form-control" tabindex="13" name="PurchaseOrderDetails[<?php echo $RecID ?>][ProductCodeText]"  id="<?php echo "ProductCodeText".$SrNo; ?>"  value="<?php echo $ProductCode;?>" list="ProductCodeList" onChange="return ProductCodeChange(<?php echo $SrNo ?>);">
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
							
							
							</div>
							<br/>
							<div align="left">
							<label>List Price</label>
							<input class="form-control" tabindex="15" type="text" name="PurchaseOrderDetails[<?php echo $RecID ?>][listpricelbl]" id="<?php echo "listpricelbl".$SrNo?>" readonly="readonly" value="<?php echo $ListPrice ?>">
						
							</div>
							<br/>
								<div align="left">
								<label> Discount %  </label>
								<input class="form-control" tabindex="17" type="text" name="PurchaseOrderDetails[<?php echo $RecID ?>][DiscountPer]" id="<?php echo "DiscountPer".$SrNo?>" onChange="return OnDiscountPercentageEditChange(<?php echo $SrNo ?>);" value="<?php echo $DiscountPercentage; ?>"   onKeyPress="return onlyNumbersDecimal();">
								<input type="hidden" name="PurchaseOrderDetails[<?php echo $RecID ?>][DiscountAmt]" id="<?php echo "DiscountAmt".$SrNo?>" value="<?php echo $DiscountAmt ?>" >

								</div>	
								
								<br/>
								<div align="left">
								<label> GST %  </label>
								<input class="form-control" tabindex="19" type="text" name="PurchaseOrderDetails[<?php echo $RecID ?>][GSTPer]" id="<?php echo "GSTPer".$SrNo?>" onChange="return OnGSTPerEditChange(<?php echo $SrNo ?>);" value="<?php echo $GSTPercentage; ?>"  onKeyPress="return onlyNumbersDecimal();" >
								<input type="hidden" name="PurchaseOrderDetails[<?php echo $RecID ?>][GSTAmt]" id="<?php echo "GSTAmt".$SrNo?>"  value="<?php echo $GSTAmt; ?>" >
								
						
								</div>	
								
								<br/>
								<div align="left">
								<label > Amount  </label>
								<input class="form-control" tabindex="21" type="text" name="PurchaseOrderDetails[<?php echo $RecID ?>][amountlbl]" id="<?php echo "amountlbl".$SrNo?>" readonly="readonly" value="<?php echo $Amount; ?>">
							
								</div>	
							
							</div>
							
							<div class="col-md-12" style="padding-top:15px;" align="center">
							<button type="button" class="btn btn-info btn-sm" name="Add" id="Add" value="Add" 
								<?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="SaveRecord(<?php echo $SrNo;?>,<?php echo $RecID;?>,<?php echo $PurchaseOrderRecID;?>);"  >Save
								</button><!-- onClick="return PurchaseOrderchildvalidation();"-->
							</div>
							
						
						
						</div>
						</div>
					</div>
				</div>
		</div>
			
			<!------------------------------------------------------------------------------------------------------------------------------------------->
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
<script type="text/javascript" src="../../js/custom/PurchaseOrderChild.js"></script>