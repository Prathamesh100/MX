<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$DocumentIndexRecID	= $_GET['DocumentIndexRecID'];


if($DocumentIndexTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}



$Product = $Quantity=$Value= '';
$ProductRecID = 0;
$Array1[]='';
$valid=0;
$PSRecID=0;




$CheckDocIndexCount = "SELECT dt.DocumentType,DocNo,DocDate,c.CustomerName,cs.CustomerSegment,ps.ProductSegment,ProductSegmentRecID,dich2.ProductRecID 
						FROM document_index_header dih
						LEFT JOIN document_type dt ON dt.RecID= dih.DocumentTypeRecID
						LEFT JOIN customer c ON c.RecID= dih.CustomerRecID
						LEFT JOIN customer_segment cs ON cs.RecID= dih.CustomerSegmentRecID
						LEFT JOIN document_index_ch1 dich ON dich.DocIndexRecID=dih.RecID
						LEFT JOIN document_index_ch2 dich2 ON dich2.DocIndexRecID=dih.RecID
						LEFT JOIN productsegment ps ON ps.RecID= dich.ProductSegmentRecID
						WHERE dih.RecID=:DocumentIndexRecID";
	$CheckDocIndexCountQry = $pdo->prepare($CheckDocIndexCount);
	$CheckDocIndexCountQry->bindValue('DocumentIndexRecID', $DocumentIndexRecID);
	$CheckDocIndexCountQry->execute();
	$CheckDocIndexCountQryDS	= $CheckDocIndexCountQry->fetchAll();
	foreach($CheckDocIndexCountQryDS as $row)
	{
		$DocumentType			= $row['DocumentType'];
		$DocNo					= $row['DocNo'];
		$DocDate				= $row['DocDate'];
		$CustomerName			= $row['CustomerName'];
		$CustomerSegment		= $row['CustomerSegment'];
		$ProductSegment			= $row['ProductSegment'];
		$ProductSegmentRecID	= $row['ProductSegmentRecID'];
		$PackSizeRecID			= $row['ProductRecID'];
	}
		
	
if(isset($_POST['save']))
{
	$CheckDocIndexCount = "SELECT count(*) as COUNT FROM document_index_ch2 WHERE DocIndexRecID=:DocumentIndexRecID";
	$CheckDocIndexCountQry = $pdo->prepare($CheckDocIndexCount);
	$CheckDocIndexCountQry->bindValue('DocumentIndexRecID', $DocumentIndexRecID);
	$CheckDocIndexCountQry->execute();
	$CheckDocIndexCountQryDS	= $CheckDocIndexCountQry->fetchAll();
	foreach($CheckDocIndexCountQryDS as $row)
	{
		$DocIndexCount			= $row['COUNT'];
	}
	
	if($DocIndexCount<=0)
	{
	$Error="Enter atleast one Record";
	}
	else
	{
			if(!headers_sent())
			 { 
			   header("Location:DocumentIndexView.php");
			 }
			else
			 {
			  echo "<script>window.location.href='DocumentIndexView.php';</script>";
			 }		
	
	}

}

if(isset($_POST['Add']))
{
$Product		 = $_POST['Product'];
$Quantity   	 = $_POST['Quantity'];
$Value			 = $_POST['Value'];

	if($Product=='')
	{
	$Error=" Enter Product Name";
	}
	else if($Quantity=='' || $Quantity<=0)
	{
	$Error=" Enter Valid Quantity";
	}
	else if($Value=='' || $Value<=0)
	{
	$Error=" Enter Valid Product Value";
	}
	else
	{
	
		$CheckProductCount = "SELECT count(*) as ProductCOUNT FROM product_packsize_ch WHERE RecID=:Product";
		$CheckProductCountQry = $pdo->prepare($CheckProductCount);
		$CheckProductCountQry->bindValue('Product', $Product);
		$CheckProductCountQry->execute();
		$CheckProductCountQryDS	= $CheckProductCountQry->fetchAll();
		foreach($CheckProductCountQryDS as $row)
		{
			$ProductCount			= $row['ProductCOUNT'];
		}
		
		if($ProductCount<=0)
		{
		$Error="Product Value Not Present in Product Master";
		}
		else
		{
			$SelectProductRecID = "SELECT RecID FROM product_packsize_ch WHERE RecID=:Product";
			$SelectProductRecIDQry = $pdo->prepare($SelectProductRecID);
			$SelectProductRecIDQry->bindValue('Product', $Product);
			$SelectProductRecIDQry->execute();
			$SelectProductRecIDQryDS	= $SelectProductRecIDQry->fetchAll();
			foreach($SelectProductRecIDQryDS as $row)
			{
				$ProductRecID			= $row['RecID'];
			}
		
			
			$UniquenessCheck	= checkDouubleDuplicate('document_index_ch2','DocIndexRecID','ProductRecID',$DocumentIndexRecID,$ProductRecID,'DocIndexRecID',-1);
			/*
			$ProductCodeUniquenessCheck	= checkDouubleDuplicate('product_packsize_ch','ProductRecID','ProductCode',$ProductRecID,$ProductCode,'ProductRecID',-1);
			|| $ProductCodeUniquenessCheck==TRUE
			*/
					if($UniquenessCheck==TRUE )
					{
						$Error = "Product already present";
						$valid=0;
					}
					else
					{
		
							$insert_query="INSERT INTO document_index_ch2 (DocIndexRecID,ProductRecID,Qty,Value) VALUES(:DocumentIndexRecID,:ProductRecID,:Quantity,:Value)";
							
							$iq = $pdo->prepare($insert_query);
							$iq->bindValue('DocumentIndexRecID', $DocumentIndexRecID);
							$iq->bindValue('ProductRecID', $ProductRecID);
							$iq->bindValue('Quantity', $Quantity);
							$iq->bindValue('Value', $Value);
							$iq->execute();
					}
		}
	}
}




if(isset($_POST['DocIndexDetails']))
{
	$DocIndexDetails	= $_POST['DocIndexDetails'];
	
	if($DocIndexDetails!='')
	{
		foreach($DocIndexDetails as $key=>$obj)
		{
			$updatedProduct 	  = $obj['Product'];
			$updatedQuantity	  = $obj['Quantity'];
			$updatedValue		  = $obj['Value'];
			
			
			
			if(isset($obj['deletebutton']))
			{
				//check if rights assigned				
				$DeleteRecord	= $pdo->prepare("DELETE FROM document_index_ch2 WHERE RecID=:key");
				$DeleteRecord->bindValue('key',$key);
				$DeleteRecord->execute();
			}
			
			
				if(isset($obj['savebutton']))
				{
				
						$CheckProductCount = "SELECT count(*) as ProductCOUNT FROM product_packsize_ch WHERE RecID=:updatedProduct";
						$CheckProductCountQry = $pdo->prepare($CheckProductCount);
						$CheckProductCountQry->bindValue('updatedProduct', $updatedProduct);
						$CheckProductCountQry->execute();
						$CheckProductCountQryDS	= $CheckProductCountQry->fetchAll();
						foreach($CheckProductCountQryDS as $row)
						{
							$ProductCount			= $row['ProductCOUNT'];
						}
						
						if($ProductCount<=0)
						{
						$Error="Product Value Not Present in Product Master";
						}
						else
						{
							$SelectProductRecID = "SELECT RecID FROM product_packsize_ch WHERE RecID=:updatedProduct";
							$SelectProductRecIDQry = $pdo->prepare($SelectProductRecID);
							$SelectProductRecIDQry->bindValue('updatedProduct', $updatedProduct);
							$SelectProductRecIDQry->execute();
							$SelectProductRecIDQryDS	= $SelectProductRecIDQry->fetchAll();
							foreach($SelectProductRecIDQryDS as $row)
							{
								$ProductRecID			= $row['RecID'];
							}
						
						$UniquenessCheck	= checkDouubleDuplicate('document_index_ch2','DocIndexRecID','ProductRecID',$DocumentIndexRecID,$ProductRecID,'RecID',$key);
			
			//	$ProductCodeUniquenessCheck	= checkDouubleDuplicate('product_packsize_ch','ProductRecID','ProductCode',$ProductRecID,$updatedProductCode,'RecID',$key);
				//|| $ProductCodeUniquenessCheck==TRUE
				if($UniquenessCheck==TRUE )
				{
					$Error = "Product already present";
					$valid=0;
				}
				else
				{
					$UpdateRecord = $pdo->prepare("UPDATE document_index_ch2 SET ProductRecID=:ProductRecID,Qty=:updatedQuantity,
																				  Value=:updatedValue WHERE RecID=:key ");
					$UpdateRecord->bindValue('ProductRecID',$ProductRecID);
					$UpdateRecord->bindValue('updatedQuantity',$updatedQuantity);
					$UpdateRecord->bindValue('updatedValue',$updatedValue);
					$UpdateRecord->bindValue('key',$key);
					$UpdateRecord->execute();
					}
				}
			}
		}
	}
}

if(isset($_POST['Back']))
{
			
			if(!headers_sent())	
			{
				header("Location:DocumentIndexNew.php?DocumentIndexRecID=$DocumentIndexRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='DocumentIndexNew.php?DocumentIndexRecID=$DocumentIndexRecID&Edit=$Edit';</script>";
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
	<li class="breadcrumb-item"><a href="../DocumentIndex/DocumentIndexView.php">Document Index</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-lab-alt text-primary"></i><strong class="h5"> Document Index </strong>
				<div class="card-actions">
					<button onClick="window.location='../DocumentIndex/DocumentIndexView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			<form id="DocumentIndexNewForm" method="post" action="DocumentIndexChild.php?Edit=<?php echo $Edit;?>&DocumentIndexRecID=<?php echo $DocumentIndexRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row" >
			<div class="col-sm-2">
				<div class="callout callout-info">
					<small class="text-muted">Document Type</small>
					<br>
					<strong class="h5"><?php echo $DocumentType;?></strong>
					<div class="chart-wrapper">
						<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
					</div>
				</div>
			</div>
			<div class="col-sm-2" >
				<div class="callout callout-success">
					<small class="text-muted">Document No.</small>
					<br>
					<strong class="h5"><?php echo $DocNo;?></strong>
					<div class="chart-wrapper">
					<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
					</div>
				</div>
		
										
		</div>
		
		<div class="col-sm-2" >
				<div class="callout callout-danger">
					<small class="text-muted">Document Date</small>
					<br>
					<strong class="h5"><?php echo convertdateto($DocDate);?></strong>
					<div class="chart-wrapper">
					<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
					</div>
				</div>
		
										
		</div>
		
		<div class="col-sm-2" >
				<div class="callout callout-warning">
					<small class="text-muted">Customer</small>
					<br>
					<strong class="h5"><?php echo $CustomerName;?></strong>
					<div class="chart-wrapper">
					<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
					</div>
				</div>
		
										
		</div>
		
		<div class="col-sm-2" >
				<div class="callout callout-default">
					<small class="text-muted">Customer Segment</small>
					<br>
					<strong class="h5"><?php echo $CustomerSegment;?></strong>
					<div class="chart-wrapper">
					<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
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
								<th style="width:5%;">Sr No</th>
								<th style="width:15%;">Product </th>
								<th style="width:15%;">Quantity </th>
								<th style="width:15%;">Value </th>

								<th style="width:20%;">Action</th>
								</tr>
								</thead>
								<tbody>
								<tr>
								<td align="center">NEW >> </td>
								<td align="center">
								<select id="Product" name="Product" class="form-control" style="width:88%;display:inline;">
											<option value="">SELECT</option>
											   <?php 
											   $pdo = Database::connect();
												$PackSizeQry=$pdo->prepare("SELECT ch.RecID,ProductName,ProductCode,ps.PackSize,U.UnitOfMeasure,U.Abbrevation,
																		ps.UnitSize
																		FROM product_packsize_ch ch
																		LEFT JOIN product p ON p.RecID=ch.ProductRecID
																		LEFT JOIN pack_size ps ON ps.RecID=ch.PackSizeRecID
																		LEFT JOIN uom U ON U.RecID=ps.UOMRecID
																		WHERE p.ProductSegmentRecID=1
																		ORDER BY ProductName,ProductCode"); 
												$PackSizeQry->execute();
												$Result=$PackSizeQry->fetchAll();
												foreach ($Result as $row)
												{
													$SPackSizeRecID=$row['RecID'];
													$ProductName=$row['ProductName'];
													$ProductCode=$row['ProductCode'];
													$PackSize=$row['PackSize'];
													$UnitSize=$row['UnitSize'];
													$UnitOfMeasure=$row['Abbrevation'];
													
												?>			
												<option value="<?php echo $SPackSizeRecID;?>"><?php if($PackSize>1 && $UnitSize>1)
													{ 
													echo $ProductName.' '.$UnitSize.' X '.$PackSize.' '.$UnitOfMeasure; 
													}
													if($PackSize==1 && $UnitSize>1)
													{
													echo $ProductName.' '.$UnitSize.' '.$UnitOfMeasure;
													}
													if($PackSize>1 && $UnitSize==1)
													{
													echo $ProductName.' '.$PackSize.' '.$UnitOfMeasure;
													}
													if($PackSize==1 && $UnitSize==1)
													{
													echo $ProductName.' '.'1 '.$UnitOfMeasure;
													}?></option>
												<?php	
												}
												?>
											</select><font color="#FF0000" > *</font>
								
								</td>
											
								<td align="center">
	
								<input type="text" class="form-control" id="Quantity" name="Quantity" placeholder="Quantity" value="<?php //echo $Quantity;?>"  onKeyPress="return onlyNumbersDecimal();" style="width:88%;display:inline;"  tabindex="2" <?php if($Edit==2){?> disabled="disabled" <?php }?> ><font color="#FF0000" > *</font>
								</td>
								
								
								<td align="center">
	
								<input type="text" class="form-control" id="Value" name="Value" placeholder="Value" value="<?php //echo $Value; ?>"  onKeyPress="return onlyNumbersDecimal();" style="width:88%;display:inline;"  tabindex="3" <?php if($Edit==2){?> disabled="disabled" <?php }?> ><font color="#FF0000" > *</font>
								</td>
								
								
	
											
								<td id="Viewtd" align="center">
								<button type="submit" class="btn btn-success" name="Add" id="Add" value="Add" 
								<?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="return DocIndexchildvalidation();" >Add
								</button>
								</td>
								</tr>
								<?php 
								$SelectDocIndexchDetails	= "SELECT di.RecID,di.Qty,di.Value,p.ProductName, di.InstallationDocRecID,ch.ProductCode,
																di.ProductRecID,ps.PackSize,U.UnitOfMeasure,U.Abbrevation,ps.UnitSize
													   FROM document_index_ch2 di
													   LEFT JOIN product_packsize_ch ch ON di.ProductRecID=ch.RecID
													   LEFT JOIN product p ON p.RecID= ch.ProductRecID
													   LEFT JOIN pack_size ps ON ps.RecID=ch.PackSizeRecID
													   LEFT JOIN uom U ON U.RecID=ps.UOMRecID
													   WHERE di.DocIndexRecID=$DocumentIndexRecID";
								$SelectDocIndexchDetailsQry = $pdo->prepare($SelectDocIndexchDetails);
								$SelectDocIndexchDetailsQry->execute();
								$SelectDocIndexchDetailsQryDS	= $SelectDocIndexchDetailsQry->fetchAll();
								$SrNo=1;
								foreach($SelectDocIndexchDetailsQryDS as $row1)
								{
								$RecID				      = $row1['RecID'];
								$vProductName		      = $row1['ProductName'];
								$vQuantity			      = $row1['Qty'];
								$vValue				      = $row1['Value'];
								$InstallationDocRecID     = $row1['InstallationDocRecID'];
								$ProductCode              = $row1['ProductCode'];
								$PackSizeRecID            = $row1['ProductRecID'];
								$vPackSize                = $row1['PackSize'];
								$vUnitSize                = $row1['UnitSize'];
								$vUnitOfMeasure           = $row1['Abbrevation'];
								
								
								
								
								?>
								<tr>
									
								<td id="Viewtd" style="text-align:center" width="5%"><?php echo $SrNo ?>
								</td>
								
								<td id="Viewtd" style="text-align:center" width="15%">
								<select id="<?php echo "ProductTxt".$SrNo?>" name="DocIndexDetails[<?php echo $RecID ?>][Product]" class="form-control" 
								style=" display:none; width:90%;">
											<option value="">SELECT</option>
											   <?php 
											   $pdo = Database::connect();
												$PackSizeQry=$pdo->prepare("SELECT ch.RecID,ProductName,ProductCode,ps.PackSize,U.UnitOfMeasure,U.Abbrevation,
																		ps.UnitSize
																		FROM product_packsize_ch ch
																		LEFT JOIN product p ON p.RecID=ch.ProductRecID
																		LEFT JOIN pack_size ps ON ps.RecID=ch.PackSizeRecID
																		LEFT JOIN uom U ON U.RecID=ps.UOMRecID
																		WHERE p.ProductSegmentRecID=1
																		ORDER BY ProductName,ProductCode"); 
												$PackSizeQry->execute();
												$Result=$PackSizeQry->fetchAll();
												foreach ($Result as $row)
												{
													$SPackSizeRecID=$row['RecID'];
													$ProductName=$row['ProductName'];
													$ProductCode=$row['ProductCode'];
													$PackSize=$row['PackSize'];
													$UnitSize=$row['UnitSize'];
													$UnitOfMeasure=$row['Abbrevation'];
													
												?>			
												<option value="<?php echo $SPackSizeRecID;?>" <?php if($SPackSizeRecID==$PackSizeRecID) {?> selected="selected" <?php }?> >											<?php if($PackSize>1 && $UnitSize>1)
													{ 
													echo $ProductName.' '.$UnitSize.' X '.$PackSize.' '.$UnitOfMeasure; 
													}
													if($PackSize==1 && $UnitSize>1)
													{
													echo $ProductName.' '.$UnitSize.' '.$UnitOfMeasure;
													}
													if($PackSize>1 && $UnitSize==1)
													{
													echo $ProductName.' '.$PackSize.' '.$UnitOfMeasure;
													}
													if($PackSize==1 && $UnitSize==1)
													{
													echo $ProductName.' '.'1 '.$UnitOfMeasure;
													} ?></option>
												<?php	
												}
												?>
											</select>
								
								
								<label style="color:#FF0000;display:none" id="<?php echo "ProductStar".$SrNo ?>"  style="display:none">*</label>
								<label style="width:90% ; font-weight:200;"    id="<?php echo "ProductLbl".$SrNo?>"><?php if($vPackSize>1 && $vUnitSize>1)
													{ 
													echo $vProductName.' '.$vUnitSize.' X '.$vPackSize.' '.$vUnitOfMeasure; 
													}
													if($vPackSize==1 && $vUnitSize>1)
													{
													echo $vProductName.' '.$vUnitSize.' '.$vUnitOfMeasure;
													}
													if($vPackSize>1 && $vUnitSize==1)
													{
													echo $vProductName.' '.$vPackSize.' '.$vUnitOfMeasure;
													}
													if($vPackSize==1 && $vUnitSize==1)
													{
													echo $vProductName.' '.'1 '.$vUnitOfMeasure;
													} ?></label>
								</td>
									
								<td id="Viewtd" style="text-align:center" width="15%">	
									<input type="text" class="form-control" id="<?php echo "QuantityTxt".$SrNo ?>" 
									name="DocIndexDetails[<?php echo $RecID ?>][Quantity]" placeholder="Quantity" 
									value="<?php echo $vQuantity;?>" style="display:none; width:60%" onKeyPress="return onlyNumbersDecimal();" >
								
									<label style="color:#FF0000;display:none" id="<?php echo "QuantityStar".$SrNo ?>" >*</label>
									<label style="width:90%; font-weight:200;"    id="<?php echo "QuantityLbl".$SrNo?>"><?php echo $vQuantity ?></label>
								</td>
								
								
								<td id="Viewtd" style="text-align:center" width="15%">	
									<input type="text" class="form-control" id="<?php echo "ValueTxt".$SrNo ?>" 
									name="DocIndexDetails[<?php echo $RecID ?>][Value]" placeholder="Value" 
									value="<?php echo $vValue;?>" style="display:none; width:60%" onKeyPress="return onlyNumbersDecimal();" >
								
									<label style="color:#FF0000;display:none" id="<?php echo "ValueStar".$SrNo ?>" >*</label>
									<label style="width:90%; font-weight:200;"    id="<?php echo "ValueLbl".$SrNo?>"><?php echo $vValue ?></label>
								</td>
								
								
						
								
									
									<td id="Viewtd" style="text-align:center">											
									
									<button type="submit"  name="DocIndexDetails[<?php echo $RecID ?>][savebutton]"  
									id="<?php echo "savebutton".$SrNo?>" <?php if($Edit==2){?> disabled="disabled" <?php }?>
									class="btn btn-outline-success btn-sm"  style="display:none;" onClick="return hideThisDocIndexDetailsSaveButton(<?php echo $SrNo ?>);" >
									<span class="fa fa-check"></span> 
									</button>&nbsp;
								
									<button type="button" name="DocIndexDetails[<?php echo $RecID ?>][cancelbutton]" 
									id="<?php echo "cancelbutton".$SrNo?>"  <?php if($Edit==2){?> disabled="disabled" <?php }?>
									class="btn btn-outline-danger btn-sm"   style="display:none;" onClick="return CancelDocIndexDetailsEdit(<?php echo $SrNo ?>);"
									 data-toggle="tooltip" data-placement="top" title="Cancel" >
									<span class="fa fa-remove" ></span>
									</button>&nbsp;
								
									<button type="button" name="DocIndexDetails[<?php echo $RecID ?>][editbutton]" 
									id="<?php echo "editbutton".$SrNo?>" <?php if($Edit==2){?> disabled="disabled" <?php }?>
									 class="btn btn-outline-primary btn-sm" onClick="return editDocIndexDetailschk(<?php echo $SrNo ?>);"  data-toggle="tooltip" 
									data-placement="top" title="Edit" <?php if($InstallationDocRecID>0){?>disabled="disabled"<?php } ?>>
									<i class="fa fa-pencil " ></i>
									</button>
									
								
									<button type="submit" name="DocIndexDetails[<?php echo $RecID ?>][deletebutton]" 
									id="<?php echo "deletebutton".$SrNo?>" <?php if($Edit==2){?> disabled="disabled" <?php }?>
									 class="btn btn-outline-danger btn-sm"  data-toggle="tooltip" data-placement="top" title="Delete"
									 <?php if($InstallationDocRecID>0){?>disabled="disabled"<?php } ?> >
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
								
								<button type="submit" class="btn btn-primary" name="save" id="save" value="Save" ><i class="fa fa-check">&nbsp;</i>Save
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
$pdo = Database::disconnect();
?>
<script src="../../js/custom/DocumentIndex.js"></script>