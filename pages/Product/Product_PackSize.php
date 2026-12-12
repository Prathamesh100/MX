<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$ProductRecID		= $_GET['ProductRecID'];
$ProductSegmentRecID = $_GET['ProductSegmentRecID'];
$Hide				= $_GET['Hide'];

if($ProductMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ProductCode = $ListPrice= $AliasProductCode='';
$CompanyRecID = 0;
$Array1[]='';
$valid=0;
$PSRecID=0;
$UnitSaleAllowed=0;
$Active=1;
$UOMRecID=-1;	
$PackSizeRecID=-1;	
	$SelectProductHeaderTxt = "SELECT * FROM product P 
								LEFT JOIN productsegment PS ON PS.RecID=P.ProductSegmentRecID
								WHERE P.RecID=:ProductRecID";
	$SelectProductHeaderQry = $pdo->prepare($SelectProductHeaderTxt);
	$SelectProductHeaderQry->bindValue('ProductRecID', $ProductRecID);
	$SelectProductHeaderQry->execute();
	$SelectProductHeaderQryDS	= $SelectProductHeaderQry->fetchAll();
	foreach($SelectProductHeaderQryDS as $row)
	{
		$ProductName			= $row['ProductName'];
		$ProductSegment			= $row['ProductSegment'];
	}
	
		

	
	
if(isset($_POST['save']))
{
	$CheckPackSizeCount = "SELECT count(*) as COUNT FROM product_packsize_ch WHERE ProductRecID=:ProductRecID";
	$CheckPackSizeCountQry = $pdo->prepare($CheckPackSizeCount);
	$CheckPackSizeCountQry->bindValue('ProductRecID', $ProductRecID);
	$CheckPackSizeCountQry->execute();
	$CheckPackSizeCountQryDS	= $CheckPackSizeCountQry->fetchAll();
	foreach($CheckPackSizeCountQryDS as $row)
	{
		$PacksizeCount			= $row['COUNT'];
	}
	
	if($PacksizeCount<=0)
	{
	$Error="Enter atleast one Record";
	}
	else
	{
			if(!headers_sent())
			 { 
			   header("Location:ProductView.php");
			 }
			else
			 {
			  echo "<script>window.location.href='ProductView.php';</script>";
			 }		
	
	}

}

if(isset($_POST['Add']))
{
$PackSizeRecID 		= $_POST['PackSizeRecID'];
$ProductCode   		= trim($_POST['ProductCode']);
$AliasProductCode   = trim($_POST['AliasProductCode']);
$ListPrice			= trim($_POST['ListPrice']);
//$UOMRecID	   = $_POST['UOMRecID'];

	if(isset($_POST['Active']))
	{
		$Active=1;
	}
	else
	{
		$Active=0;
	}

	if(isset($_POST['UnitSaleAllowed']))
	{
		$UnitSaleAllowed=1;
	}
	else
	{
		$UnitSaleAllowed=0;
	}
		
	if($PackSizeRecID==-1)
	{
			$Error = "Select Pack Size";
			$valid=0;
	}
	else if($ProductCode=='')
	{
			$Error = "Enter Product Code";
			$valid=0;
	}
	else if($ListPrice=='' || $ListPrice<=0)
	{
			$Error = "Enter valid List Price";
			$valid=0;
	}
	
	else
	{	
			$UniquenessCheck	= checkDouubleDuplicate('product_packsize_ch','ProductRecID','PacksizeRecID',$ProductRecID,$PackSizeRecID,'ProductRecID',-1);
		
		//	$ProductCodeUniquenessCheck	= checkDouubleDuplicate('product_packsize_ch','ProductRecID','ProductCode',$ProductRecID,$ProductCode,'ProductRecID',-1);
			
			$ProductCodeUniquenessCheck = checkDuplicate('product_packsize_ch','ProductCode',$ProductCode,'RecID',-1);
			
			$AliasProductCodeUniquenessCheck = checkDuplicate('product_packsize_ch','AliasProductCode',$AliasProductCode,'RecID',-1);
				
				
				if($UniquenessCheck==TRUE || ($ProductCodeUniquenessCheck==TRUE || $AliasProductCodeUniquenessCheck==TRUE))
				{
					$Error = "Product Pack Size/Product Code/ Alias Product Code already present";
					$valid=0;
				}
				else
				{
		
						$insert_query="INSERT INTO product_packsize_ch (ProductRecID,PacksizeRecID,ProductCode,AliasProductCode,ListPrice,Active,UnitSaleAllowed) VALUES(:ProductRecID,:PackSizeRecID,:ProductCode,:AliasProductCode,:ListPrice,:Active,:UnitSaleAllowed)";
						
						$iq = $pdo->prepare($insert_query);
						$iq->bindValue('ProductRecID', $ProductRecID);
						$iq->bindValue('PackSizeRecID', $PackSizeRecID);
						$iq->bindValue('ProductCode', $ProductCode);
						$iq->bindValue('AliasProductCode', $AliasProductCode);
						$iq->bindValue('ListPrice', $ListPrice);
						//$iq->bindValue('UOMRecID', $UOMRecID);
						$iq->bindValue('Active', $Active);
						$iq->bindValue('UnitSaleAllowed',$UnitSaleAllowed);
						$iq->execute();
						
						$PackSizeRecID=-1;$ProductCode='';$ListPrice='';
						
						
				}
		}
}




if(isset($_POST['ProductPackSizeDetails']))
{
	$ProductPackSizeDetails	= $_POST['ProductPackSizeDetails'];
	
	if($ProductPackSizeDetails!='')
	{
		foreach($ProductPackSizeDetails as $key=>$obj)
		{
			 $ProductPSCountHidn  = $obj['ProductPSCountHidn'];
			
			if($ProductPSCountHidn>0)
			{
				 $updatedPackSize	  = $obj['PackSizeHidn'];
				 $updatedProductCode  = trim($obj['ProductCodeHidn']);
				 
				 $updatedAliasProductCode = trim($obj['AliasProductCodeHidn']);
				 $updatedListPrice	  = trim($obj['ListPriceHidn']);
				 
			}
			else
			{
				$updatedPackSize 	  = $obj['packsize'];
				$updatedProductCode   	  =trim($obj['ProductCode']);
				$updatedAliasProductCode  =trim($obj['AliasProductCode']);
				$updatedListPrice		  = trim($obj['ListPrice']);
			}
			
			//$updatedUnitOfMeasure = $obj['UnitOfMeasure'];
			//$updatedActive		  = $obj['Active'];
			if(isset($obj['Active']))
			{
			$updatedActive=1;
			}
			else
			{
			$updatedActive=0;
			}
			
			if(isset($obj['UnitSaleAllowed']))
			{
			$UpdatedUnitSaleAllowed=1;
			}
			else
			{
			$UpdatedUnitSaleAllowed=0;
			}
			
			
			if(isset($obj['deletebutton']))
			{
				//check if rights assigned				
				$DeleteRecord	= $pdo->prepare("DELETE FROM product_packsize_ch WHERE RecID=:key");
				$DeleteRecord->bindValue('key',$key);
				$DeleteRecord->execute();
			}
			
			$UniquenessCheck	= checkDouubleDuplicate('product_packsize_ch','ProductRecID','PacksizeRecID',$ProductRecID,$updatedPackSize,'RecID',$key);
			
			$ProductCodeUniquenessCheck	= checkDuplicate('product_packsize_ch','ProductCode',$updatedProductCode,'RecID',$key);
			
			$AliasProductCodeUniquenessCheck	= checkDuplicate('product_packsize_ch','AliasProductCode',$updatedAliasProductCode,'RecID',$key);
			
			if($updatedPackSize==-1)	
			{
				$Error = "Select Pack Size";
				$valid=0;
			}	
			else if($updatedProductCode=='')	
			{
				$Error = "Enter Product Code";
				$valid=0;
			}	
			else if($updatedListPrice=='' || $updatedListPrice<=0 )	
			{
				$Error = "Enter Valid List";
				$valid=0;
			}						
			else if($UniquenessCheck==TRUE || ($ProductCodeUniquenessCheck==TRUE || $AliasProductCodeUniquenessCheck==TRUE))
			{
				$Error = "Product Pack Size /Product Code/ Alias Product Code already present";
				$valid=0;
			}
			else
			{
				if(isset($obj['savebutton']))
				{
					$UpdateRecord = $pdo->prepare("UPDATE product_packsize_ch SET PackSizeRecID=:updatedPackSize,ProductCode=:updatedProductCode,
																				  AliasProductCode=:updatedAliasProductCode,
																				  ListPrice=:updatedListPrice,
																				  Active=:updatedActive,
																				  UnitSaleAllowed=:UpdatedUnitSaleAllowed
																				   WHERE RecID=:key ");
					$UpdateRecord->bindValue('updatedPackSize',$updatedPackSize);
					$UpdateRecord->bindValue('updatedProductCode',$updatedProductCode);
					$UpdateRecord->bindValue('updatedAliasProductCode',$updatedAliasProductCode);
					$UpdateRecord->bindValue('updatedListPrice',$updatedListPrice);
					//$UpdateRecord->bindValue('updatedUnitOfMeasure',$updatedUnitOfMeasure);
					$UpdateRecord->bindValue('updatedActive',$updatedActive);
					$UpdateRecord->bindValue('UpdatedUnitSaleAllowed',$UpdatedUnitSaleAllowed);
					$UpdateRecord->bindValue('key',$key);
					$UpdateRecord->execute();
				}
			}
		}
	}
}


if(isset($_POST['Back']))
{
			if(!headers_sent())	
			{
				header("Location:ProductNew.php?ProductRecID=$ProductRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID");
			}
			else
			{
				echo "<script>window.location.href='ProductNew.php?ProductRecID=$ProductRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID';</script>";
			}
}

include('../../common/navigationbar.php');
?>

<script type="text/javascript">



</script>

<Body style="min-width:500px;">
<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item"><a href="../Product/ProductView.php">Product</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated ">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-lab-alt text-primary"></i><strong class="h5"> Product </strong>
				<div class="card-actions">
					<button onClick="window.location='../Product/ProductView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="ProductNewForm" method="post" action="Product_PackSize.php?Edit=<?php echo $Edit;?>&ProductRecID=<?php echo $ProductRecID; ?>&ProductSegmentRecID=<?php echo $ProductSegmentRecID ?>&Hide=<?php echo $Hide ?>" enctype="multipart/form-data">
			<input type="hidden" name="ProductRecID" id="ProductRecID" value="<?php echo $ProductRecID ?>"/>
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row" >
	<div class="col-sm-4">
		<div class="callout callout-info">
			<small class="text-muted">Product Name</small>
			<br>
			<strong class="h5"><?php echo $ProductName;?></strong>
			<div class="chart-wrapper">
				<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
			</div>
		</div>
	</div>
	<div class="col-sm-4" >
		<div class="callout callout-success">
			<small class="text-muted">Product Segment</small>
			<br>
			<strong class="h5"><?php echo $ProductSegment;?></strong>
			<div class="chart-wrapper">
			
			</div>
		</div>

							    
</div>
				<br/>
			<div class="col-md-12" style="padding-left:2%;">
			
		</div>
			<br/>
					
						<div class="col-md-12">
							<div class="form-group" align="center">
							<div style="width:100%;">
								<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
								<thead>
								<tr>
								<th style="width:8%; vertical-align:top">Sr No</th>
								<th style="width:15%;vertical-align:top">Pack size</th>
								<th style="width:15%;vertical-align:top">Product Code</th>
								<th style="width:15%;vertical-align:top">Alias Prod. Code</th>
								<th style="width:14%;vertical-align:top">List Price</th>
								<th style="width:5%;vertical-align:top">Active</th>
								<th style="width:12%;vertical-align:top">Unit Sale Allowed</th>
								<th style="width:15%; text-align:center;vertical-align:top">Action</th>
								</tr>
								</thead>
								<tbody>
								<tr>
								<td align="center">NEW >>  </td>
								<td align="center"><select id="PackSizeRecID" name="PackSizeRecID" class="form-control" style="width:88%;display:inline;" 
								<?php if($Hide==1) {?> disabled="disabled" <?php }?> >
											<option value="-1">SELECT</option>
											   <?php 
											   $pdo = Database::connect();
												$PackSizeQry=$pdo->prepare("SELECT DISTINCT PS.RecID,PackSize,U.UnitOfMeasure,Abbrevation,UnitSize 
																			FROM pack_size PS
																			LEFT JOIN uom U ON U.RecID=PS.UOMRecID
   																			LEFT JOIN product_segment_packsize_ch ppc ON ppc.PacksizeRecID=PS.RecID
                                                          					WHERE ppc.ProductSegmentRecID=:ProductSegment 
 																			AND PS.RecID NOT IN 
																			(SELECT x.PacksizeRecID FROM product_packsize_ch x
                                                                               LEFT JOIN product_segment_packsize_ch y ON y.PacksizeRecID=x.PacksizeRecID
                                                                               LEFT JOIN product_packsize_ch z ON z.PacksizeRecID=y.PacksizeRecID
                                                                               WHERE y.ProductSegmentRecID=:YProductSegment AND z.ProductRecID=:ProductRecID)"); 
												$PackSizeQry->bindValue('ProductSegment',$ProductSegmentRecID);
												$PackSizeQry->bindValue('YProductSegment',$ProductSegmentRecID);
												$PackSizeQry->bindValue('ProductRecID',$ProductRecID);
												$PackSizeQry->execute();
												$Result=$PackSizeQry->fetchAll();
												foreach ($Result as $row)
												{
													$SPackSizeRecID=$row['RecID'];
													$PackSize=$row['PackSize'];
													$UnitOfMeasure=$row['Abbrevation'];
													$UnitSize=$row['UnitSize'];
													
									
													
												?>			
												<option value="<?php echo $SPackSizeRecID;?>" <?php if($SPackSizeRecID==$PackSizeRecID) { ?> selected="selected"<?php } ?> ><?php if($PackSize>1 && $UnitSize>1)
													{ 
													echo $UnitSize.' X '.$PackSize.' '.$UnitOfMeasure; 
													}
													if($PackSize==1 && $UnitSize>1)
													{
													echo $UnitSize.' '.$UnitOfMeasure;
													}
													if($PackSize>1 && $UnitSize==1)
													{
													echo $PackSize.' '.$UnitOfMeasure;
													}
													if($PackSize==1 && $UnitSize==1)
													{
													echo '1 '.$UnitOfMeasure;
													}?></option>
												<?php	
												}
												?>
											</select><font color="#FF0000"> *</font></td>
											
								<td align="center">
	
								<input type="text" class="form-control" id="ProductCode" name="ProductCode" placeholder="Product Code"   onKeyPress="return NoSpecialCharValidation();"  tabindex="2" style="width:88%;display:inline;" <?php if($Hide==1) {?> readonly="readonly" <?php }?> value="<?php echo $ProductCode ?>" >
								<font color="#FF0000"> *</font></td>
								
								<td align="center">
	
								<input type="text" class="form-control" id="AliasProductCode" name="AliasProductCode" placeholder="Alias Product Code"   onKeyPress="return NoSpecialCharValidation();"  tabindex="2" style="width:88%;display:inline;" <?php if($Hide==1) {?> readonly="readonly" <?php }?> value="<?php echo $AliasProductCode ?>" >
								<font color="#FF0000"> *</font></td>
								
								
								<td align="center">
	
								<input type="text" class="form-control" id="ListPrice" name="ListPrice" placeholder="List Price"  onKeyPress="return onlyNumbersDecimal();"  tabindex="3" style="width:88%;display:inline;" <?php if($Hide==1) {?> readonly="readonly" <?php }?> value="<?php echo $ListPrice ?>">
								<font color="#FF0000"> *</font></td>
								
								
								<?php /*?><td align="center"><select id="UOMRecID" name="UOMRecID" class="form-control" style="width:70%">
											<option value="-1">SELECT</option>
											   <?php 
											   $pdo = Database::connect();
												$UOMQry=$pdo->prepare("SELECT RecID,UnitOfMeasure FROM uom
																				 WHERE RecID!=-1"); 
												$UOMQry->execute();
												$Result=$UOMQry->fetchAll();
												foreach ($Result as $row)
												{
													$SUOMRecID=$row['RecID'];
													$UnitOfMeasure=$row['UnitOfMeasure'];
													
												?>			
												<option value="<?php echo $SUOMRecID;?>"><?php echo $UnitOfMeasure;?></option>
												<?php	
												}
												?>
											</select><font color="#FF0000">*</font></td><?php */?>
											
								<td align="center">
	<input type="checkbox" name="Active" id="Active" value="<?php echo $Active;?>" <?php if($Active==1){?> checked="checked"<?php }?> 
	<?php if($Hide==1) {?> onclick="return false" <?php }?> /><label class="control-label-sm" for="Active"></label>
	</td>						
							
							<td align="center">
	<input type="checkbox" name="UnitSaleAllowed" id="UnitSaleAllowed" value="<?php echo $UnitSaleAllowed;?>" <?php if($UnitSaleAllowed==1){?> checked="checked"<?php }?> 
	<?php if($Hide==1) {?> onclick="return false" <?php }?> /><label class="control-label-sm" for="Active"></label>
	</td>
	
											
								<td  align="center">
								<button type="submit" class="btn btn-success" name="Add" id="Add" value="Add" 
								<?php if($Edit==2 || $Hide==1){?> disabled="disabled" <?php }?> onClick="return ProductPacksizechildvalidation();" >Add
								</button>
								</td>
								</tr>
								<?php 
								$SelectPGPSDetails	= "SELECT pgpc.RecID,ps.PackSize,pgpc.PacksizeRecID,ProductCode,AliasProductCode,ListPrice,UnitOfMeasure,Active,pgpc.UOMRecID,
														ps.UnitSize,Abbrevation,UnitSaleAllowed
													   FROM product_packsize_ch pgpc
													   LEFT JOIN pack_size ps ON ps.RecID= pgpc.PackSizeRecID
													   LEFT JOIN uom U ON U.RecID=ps.UOMRecID
													   WHERE pgpc.ProductRecID=$ProductRecID";
								$SelectPGPSDetailsQry = $pdo->prepare($SelectPGPSDetails);
								$SelectPGPSDetailsQry->execute();
								$SelectPGPSDetailsQryDS	= $SelectPGPSDetailsQry->fetchAll();
								$SrNo=1;
								foreach($SelectPGPSDetailsQryDS as $row1)
								{
								$RecID				= $row1['RecID'];
								$vPackSize			= $row1['PackSize'];
								$vPackSizerecid		= $row1['PacksizeRecID'];
								$vProductCode		= $row1['ProductCode'];
								$vAliasProductCode		= $row1['AliasProductCode'];
								$vListPrice				= $row1['ListPrice'];
								$vUnitOfMeasure		= $row1['Abbrevation'];
								$vUnitSize			= $row1['UnitSize'];
								$vActive			= $row1['Active'];
								$UOMRecID			= $row1['UOMRecID'];
								$vUnitSaleAllowed	= $row1['UnitSaleAllowed'];
								
								
								$checkProductInRetailSaleQry	= $pdo->prepare("SELECT count(ProductPacksizeRecID) as ProductPSCount FROM retail_sale_ch rsc
																							 WHERE rsc.ProductPacksizeRecID=:RecID");
									$checkProductInRetailSaleQry->bindValue('RecID',$RecID);
									$checkProductInRetailSaleQry->execute();
									$checkProductInRetailSaleQryDS	= $checkProductInRetailSaleQry->fetch();
									$ProductPSCountRS				    = $checkProductInRetailSaleQryDS['ProductPSCount'];
									
									
									$checkProductInPriceListQry	= $pdo->prepare("SELECT count(ProductPackSizeRecID) as PSCount FROM product_packsize_pricelist_ch pppch
																							 WHERE pppch.ProductPackSizeRecID=:RecID");
									$checkProductInPriceListQry->bindValue('RecID',$RecID);
									$checkProductInPriceListQry->execute();
									$checkProductInPriceListQryDS	= $checkProductInPriceListQry->fetch();
									$PSCount						= $checkProductInPriceListQryDS['PSCount'];
								
								?>
								<tr>
									
								<td id="Viewtd" style="text-align:center" width="5%"><?php echo $SrNo ?>
								</td>
								
								<td id="Viewtd" style="text-align:center" width="15%">
								<input type="hidden" id="<?php echo "ProductPSCountHidn".$SrNo ?>" name="ProductPackSizeDetails[<?php echo $RecID ?>][ProductPSCountHidn]" value="<?php echo $ProductPSCountRS ?>">
								<input type="hidden" id="<?php echo "PackSizeHidn".$SrNo ?>" name="ProductPackSizeDetails[<?php echo $RecID ?>][PackSizeHidn]" 
								value="<?php echo $vPackSizerecid ?>">
								<select id="<?php echo "PackSizeTxt".$SrNo?>" name="ProductPackSizeDetails[<?php echo $RecID ?>][packsize]" 
								class="form-control" style="width:80%;display:none" >
										<option value="-1">SELECT</option>
										   <?php 
										   $pdo = Database::connect();
											$PackSizeQry=$pdo->prepare("SELECT DISTINCT PS.RecID,PackSize,U.UnitOfMeasure,Abbrevation,UnitSize 
																			FROM pack_size PS
																			LEFT JOIN uom U ON U.RecID=PS.UOMRecID
   																			LEFT JOIN product_segment_packsize_ch ppc ON ppc.PacksizeRecID=PS.RecID
                                                          					WHERE ppc.ProductSegmentRecID=:ProductSegment 
 																			AND PS.RecID NOT IN 
																			(SELECT x.PacksizeRecID FROM product_packsize_ch x
                                                                               LEFT JOIN product_segment_packsize_ch y ON y.PacksizeRecID=x.PacksizeRecID
                                                                               LEFT JOIN product_packsize_ch z ON z.PacksizeRecID=y.PacksizeRecID
                                                                               WHERE y.ProductSegmentRecID=:YProductSegment AND z.ProductRecID=:ProductRecID
																			   AND x.PacksizeRecID!=:vPackSizerecid) 
																			   "); 
											$PackSizeQry->bindValue('ProductSegment',$ProductSegmentRecID);
												$PackSizeQry->bindValue('YProductSegment',$ProductSegmentRecID);
												$PackSizeQry->bindValue('ProductRecID',$ProductRecID);
												$PackSizeQry->bindValue('vPackSizerecid',$vPackSizerecid);
											$PackSizeQry->execute();
											$Result=$PackSizeQry->fetchAll();
											foreach ($Result as $row)
											{
												$SPackSizeRecID=$row['RecID'];
												$PackSize=$row['PackSize'];
												$UnitOfMeasure=$row['Abbrevation'];
												$UnitSize=$row['UnitSize'];
												
											?>			
											<option value="<?php echo $SPackSizeRecID;?>" <?php if($SPackSizeRecID==$vPackSizerecid) {?> selected="selected" <?php }?> ><?php if($PackSize>1 && $UnitSize>1)
													{ 
													echo $UnitSize.' X '.$PackSize.' '.$UnitOfMeasure; 
													}
													if($PackSize==1 && $UnitSize>1)
													{
													echo $UnitSize.' '.$UnitOfMeasure;
													}
													if($PackSize>1 && $UnitSize==1)
													{
													echo $PackSize.' '.$UnitOfMeasure;
													}
													if($PackSize==1 && $UnitSize==1)
													{
													echo '1 '.$UnitOfMeasure;
													}?></option>
											<?php	
											}
											?>
										</select><label style="color:#FF0000;display:none" id="<?php echo "PackSizeStar".$SrNo ?>" style="display:none">*</label>
								<label style="width:90% ; font-weight:200"    id="<?php echo "PackSizeLbl".$SrNo?>">
												<?php if($vPackSize>1 && $vUnitSize>1)
													{ 
													echo $vUnitSize.' X '.$vPackSize.' '.$vUnitOfMeasure; 
													}
													if($vPackSize==1 && $vUnitSize>1)
													{
													echo $vUnitSize.' '.$vUnitOfMeasure;
													}
													if($vPackSize>1 && $vUnitSize==1)
													{
													echo $vPackSize.' '.$vUnitOfMeasure;
													}
													if($vPackSize==1 && $vUnitSize==1)
													{
													echo '1 '.$vUnitOfMeasure;
													} ?></label>
								</td>
									
								<td id="Viewtd" style="text-align:center" width="13%">	
								<input type="hidden" id="<?php echo "ProductCodeHidn".$SrNo ?>" 
								name="ProductPackSizeDetails[<?php echo $RecID ?>][ProductCodeHidn]" value="<?php echo $vProductCode ?>">
									<input type="text" class="form-control" id="<?php echo "ProductCodeTxt".$SrNo ?>" 
									name="ProductPackSizeDetails[<?php echo $RecID ?>][ProductCode]" placeholder="Product Code" 
									value="<?php echo $vProductCode;?>" style="display:none; width:80%" >
								
									<label style="color:#FF0000;display:none" id="<?php echo "ProductCodeStar".$SrNo ?>" >*</label>
									<label style="width:90%; font-weight:200;"    id="<?php echo "ProductCodeLbl".$SrNo?>"><?php echo $vProductCode ?></label>
								</td>
								
								
								<td id="Viewtd" style="text-align:center" width="13%">	
								<input type="hidden" id="<?php echo "AliasProductCodeHidn".$SrNo ?>" 
								name="ProductPackSizeDetails[<?php echo $RecID ?>][AliasProductCodeHidn]" value="<?php echo $vAliasProductCode ?>">
									<input type="text" class="form-control" id="<?php echo "AliasProductCodeTxt".$SrNo ?>" 
									name="ProductPackSizeDetails[<?php echo $RecID ?>][AliasProductCode]" placeholder="Alias Product Code" 
									value="<?php echo $vAliasProductCode;?>" style="display:none; width:80%" >
								
									<label style="color:#FF0000;display:none" id="<?php echo "AliasProductCodeStar".$SrNo ?>" >*</label>
									<label style="width:90%; font-weight:200;"    id="<?php echo "AliasProductCodeLbl".$SrNo?>"><?php echo $vAliasProductCode ?></label>
								</td>
								
								
								<td id="Viewtd" style="text-align:center" width="12%">	
								<input type="hidden" id="<?php echo "ListPriceHidn".$SrNo ?>" 
								name="ProductPackSizeDetails[<?php echo $RecID ?>][ListPriceHidn]" value="<?php echo $vListPrice ?>">
									<input type="text" class="form-control" id="<?php echo "ListPriceTxt".$SrNo ?>" 
									name="ProductPackSizeDetails[<?php echo $RecID ?>][ListPrice]" placeholder="ListPrice" 
									value="<?php echo $vListPrice;?>" style="display:none; width:80%" >
								
									<label style="color:#FF0000;display:none" id="<?php echo "ListPriceStar".$SrNo ?>" >*</label>
									<label style="width:90%; font-weight:200;"    id="<?php echo "ListPriceLbl".$SrNo?>"><?php echo $vListPrice ?></label>
								</td>
								
								
								<?php /*?><td id="Viewtd" style="text-align:center" width="15%">	
								
								<select id="<?php echo "UnitOfMeasureTxt".$SrNo?>" name="ProductPackSizeDetails[<?php echo $RecID ?>][UnitOfMeasure]" 
								class="form-control" style="width:60%;display:none" >
										<option value="-1">SELECT</option>
										   <?php 
										   $pdo = Database::connect();
											$UOMQry=$pdo->prepare("SELECT RecID,UnitOfMeasure FROM uom
																			 WHERE RecID!=-1"); 
											$UOMQry->execute();
											$Result=$UOMQry->fetchAll();
											foreach ($Result as $row)
											{
												$SUOMRecID=$row['RecID'];
												$SUnitOfMeasure=$row['UnitOfMeasure'];
												
											?>			
											<option value="<?php echo $SUOMRecID;?>" <?php if($SUOMRecID==$UOMRecID) {?> selected="selected" <?php }?> ><?php echo $SUnitOfMeasure;?></option>
											<?php	
											}
											?>
										</select><label style="color:#FF0000;display:none" id="<?php echo "UnitOfMeasureStar".$SrNo ?>" style="display:none">*</label>
								<label style="width:90% ; font-weight:200"    id="<?php echo "UnitOfMeasureLbl".$SrNo?>"><?php echo $vUnitOfMeasure ?></label>
								
								
								
									
								</td><?php */?>
								
								
								<td id="Viewtd" style="text-align:center" width="8%">	
								<?php if($vActive==1){?>
								<label style="width:50% ; font-weight:200"    id="<?php echo "ActiveLbl".$SrNo?>"><?php echo 'YES' ?></label>
								<?php }
								else
								{?>
								<label style="width:50% ; font-weight:200"    id="<?php echo "ActiveLbl".$SrNo?>"><?php echo 'NO' ?></label>
								 <?php } ?>
									<input type="checkbox" name="ProductPackSizeDetails[<?php echo $RecID ?>][Active]" id="<?php echo "ActiveTxt".$SrNo ?>" value="<?php echo $vActive;?>" <?php if($vActive==1){?> checked="checked"<?php }?> style="display:none" /><label class="control-label-sm" for="Active"></label>
									
								
								</td>
								
								<td id="Viewtd" style="text-align:center" width="12%">	
								<?php if($vUnitSaleAllowed==1){?>
								<label style="width:90% ; font-weight:200"    id="<?php echo "UnitSaleAllowedLbl".$SrNo?>"><?php echo 'YES' ?></label>
								<?php }
								else
								{?>
								<label style="width:90% ; font-weight:200"    id="<?php echo "UnitSaleAllowedLbl".$SrNo?>"><?php echo 'NO' ?></label>
								 <?php } ?>
								 
								 <input type="checkbox" name="ProductPackSizeDetails[<?php echo $RecID ?>][UnitSaleAllowed]" id="<?php echo "UnitSaleAllowedTxt".$SrNo ?>" value="<?php echo $vUnitSaleAllowed;?>" <?php if($vUnitSaleAllowed==1){?> checked="checked"<?php }?> style="display:none" /><label class="control-label-sm" for="UnitSaleAllowed"></label>
								 
									
								</td>
									
									<td id="Viewtd" style="text-align:center" width="20%">											
									
									<button type="submit"  name="ProductPackSizeDetails[<?php echo $RecID ?>][savebutton]"  
									id="<?php echo "savebutton".$SrNo?>" 
									class="btn btn-outline-success btn-sm"  style="display:none;" onClick="return hideThisProductPackSizeDetailsSaveButton(<?php echo $SrNo ?>);" <?php if($Hide==1 || $ProductPSCountRS>0) {?> disabled="disabled" <?php }?>>
									<span class="fa fa-check"></span> 
									</button>
								
									<button type="button" name="ProductPackSizeDetails[<?php echo $RecID ?>][cancelbutton]" 
									id="<?php echo "cancelbutton".$SrNo?>"  <?php if($Hide==1 || $ProductPSCountRS>0) {?> disabled="disabled" <?php }?>
									class="btn btn-outline-danger btn-sm"   style="display:none;" onClick="return CancelProductPackSizeDetailsEdit(<?php echo $SrNo ?>);"
									 data-toggle="tooltip" data-placement="top" title="Cancel" >
									<span class="fa fa-remove" ></span>
									</button>&nbsp;
								
									<button type="button" name="ProductPackSizeDetails[<?php echo $RecID ?>][editbutton]" 
									id="<?php echo "editbutton".$SrNo?>"  <?php if($Hide==1 || $ProductPSCountRS>0) {?> disabled="disabled" <?php }?>
									 class="btn btn-outline-primary btn-sm" onClick="return editProductPackSizeDetailschk(<?php echo $SrNo ?>);"  data-toggle="tooltip" 
									data-placement="top" title="Edit">
									<i class="fa fa-pencil " ></i>
									</button>&nbsp;
									
								
									<button type="submit" name="ProductPackSizeDetails[<?php echo $RecID ?>][deletebutton]" 
									id="<?php echo "deletebutton".$SrNo?>"  <?php if($Hide==1 || $ProductPSCountRS>0) {?> disabled="disabled" <?php }?>
									 class="btn btn-outline-danger btn-sm"  data-toggle="tooltip" data-placement="top" title="Delete" >
									<i class="fa fa-trash " ></i>
									</button>&nbsp;
									
									
									 <button type="button" data-toggle="modal" data-target="<?php echo '#myModal'.$RecID?>" 
									 name="ProductPackSizeDetails[<?php echo $RecID;?>][Details]" title="Price List Details" class="btn btn-outline-warning btn-sm" 
									 <?php if($PSCount<=0) {?> disabled="disabled" <?php }?> >
									 <i class="fa fa-tasks"></i></button>
									 
									 
									 <div class="modal fade" id="<?php echo 'myModal'.$RecID ?>"  role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false" >
    <!--<div class="modal-dialog modal-lg">-->
	 <div class="modal-dialog modal-default modal-lg" role="document">
      <div class="modal-content " >
        <div class="modal-header" style="padding-left:20px; padding-bottom:0px">
		<table width="80%" style=" border:hidden;background:inherit;" onMouseOver="return false;" class="table"  cellpadding="0" cellspacing="0" >
		<tr style="background:inherit">
		<td  width="80%" align="left" style="padding:0px; border-right:hidden;border-bottom:hidden; "><h4>Price List Details</h4></td>
		<td style="padding:0px; border-left:hidden;border-bottom:hidden; border-right:hidden;">  <button type="button" class="close" data-dismiss="modal">&times;</button></td>
		</tr>
		<tr style="background:inherit">
		<td width="99%" align="right" style="padding:0px; border-bottom:hidden;"><h6>Product Code- <?php echo $vProductCode;?> </h6></td><td style="padding:0px; border-left:hidden;border-bottom:hidden;"></td>
		</tr>
		
		</table>
		
       
          
        </div>
        <div class="modal-body" align="left">
       
				
			<?php 	 $PriceListDetailTxt="SELECT pppch.RecID,pppch.ListPrice,plh.PriceListName
		  			   FROM product_packsize_pricelist_ch pppch
					   LEFT JOIN price_list_header plh ON plh.RecID = pppch.PriceListHeaderRecID
					   WHERE pppch.ProductPackSizeRecID =:fetchedRecID AND pppch.Active=1 ORDER BY pppch.RecID DESC "; 
		  
		  $PriceListDetailQry = $pdo->prepare($PriceListDetailTxt);

		  $PriceListDetailQry->bindValue(':fetchedRecID', $RecID);	

		  $PriceListDetailQry->execute();
		  $PriceListDetailQryDS	= $PriceListDetailQry->fetchAll();
		  ?>
			<table  width="100%"  align="center" class="table table-hover table-bordered table-condensed datatable" >
				<thead bgcolor="#e5edf5">
				<tr>
				<th width="30%" style="text-align:left;" >Price List Name</th>
				<th width="55%" style="text-align:left;" >List Price</th>

				</tr>
				
				</thead>
				<tbody>
				<?php 
				$x=0;
				foreach($PriceListDetailQryDS as $PriceListDetailDS)
				{
				
				  $RecID	     = $PriceListDetailDS['RecID'];

				  $PriceListName  	 = $PriceListDetailDS['PriceListName'];
				  $ListPrice  	 = $PriceListDetailDS['ListPrice'];

				  
				  ?>
				  <tr>
				  				<td style="text-align:left;"><?php echo $PriceListName ;?></td>
								<td style="text-align:left;"><?php echo $ListPrice ;?></td>
								
								</tr>
							<?php 
						$x++;
				} ?>	
								
					</tbody>
				</table>
		
		
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
									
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
								<button type="submit" class="btn btn-primary" name="save" id="save" value="Save" <?php if($Edit==2){?> disabled="disabled" <?php }?> ><i class="fa fa-check">&nbsp;</i>Save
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
<script src="../../js/custom/Product.js"></script>