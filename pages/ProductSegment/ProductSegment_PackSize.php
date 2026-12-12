<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$ProductSegmentRecID	= $_GET['ProductSegmentRecID'];


if($ProductSegmentMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ProductGroup = '';
$CompanyRecID = 0;
$Array1[]='';
$valid=0;
$PSRecID=0;


	$SelectProductSegmentQry	= $pdo->prepare("SELECT * FROM productsegment WHERE RecID=:ProductSegmentRecID");
	$SelectProductSegmentQry->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
	$SelectProductSegmentQry->execute();
	$SelectProductSegmentQryDS	= $SelectProductSegmentQry->fetch();
	$ProductSegment				= $SelectProductSegmentQryDS['ProductSegment'];
	$ProductSelectionRequired	= $SelectProductSegmentQryDS['ProductSelectionRequired'];
	
	

	
if(isset($_POST['save']))
{
	$CheckPackSizeCount = "SELECT count(*) as COUNT FROM product_segment_packsize_ch WHERE ProductSegmentRecID=:ProductSegmentRecID";
	$CheckPackSizeCountQry = $pdo->prepare($CheckPackSizeCount);
	$CheckPackSizeCountQry->bindValue('ProductSegmentRecID', $ProductSegmentRecID);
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
			   header("Location:ProductSegmentView.php");
			 }
			else
			 {
			  echo "<script>window.location.href='ProductSegmentView.php';</script>";
			 }		
	
	}

}

if(isset($_POST['Add']))
{
$PackSizeRecID = $_POST['PackSizeRecID'];


		
			$UniquenessCheck	= checkDouubleDuplicate('product_segment_packsize_ch','ProductSegmentRecID','PacksizeRecID',$ProductSegmentRecID,$PackSizeRecID,'ProductSegmentRecID',-1);
		
		
				if($UniquenessCheck==TRUE)
				{
					$Error = "Product Pack Size already present";
					$valid=0;
				}
				else
				{
		
						$insert_query="INSERT INTO product_segment_packsize_ch (ProductSegmentRecID,PacksizeRecID) VALUES(:ProductSegmentRecID,:PackSizeRecID)";
						
						$iq = $pdo->prepare($insert_query);
						$iq->bindValue('ProductSegmentRecID', $ProductSegmentRecID);
						$iq->bindValue('PackSizeRecID', $PackSizeRecID);
						$iq->execute();
				}
}




if(isset($_POST['PackSizeDetails']))
{
	$PackSizeDetails	= $_POST['PackSizeDetails'];
	
	if($PackSizeDetails!='')
	{
		foreach($PackSizeDetails as $key=>$obj)
		{
			$updatedPackSize = $obj['packsize'];
			
			if(isset($obj['deletebutton']))
			{
				//check if rights assigned				
				$DeleteRecord	= $pdo->prepare("DELETE FROM product_segment_packsize_ch WHERE RecID=:key");
				$DeleteRecord->bindValue('key',$key);
				$DeleteRecord->execute();
	
			}
			
			$UniquenessCheck	= checkDouubleDuplicate('product_segment_packsize_ch','ProductSegmentRecID','PacksizeRecID',$ProductSegmentRecID,$updatedPackSize,'RecID',$key);
			
			if($UniquenessCheck==TRUE)
			{
				$Error = "Product Pack Size already present";
				$valid=0;
			}
			else
			{
				if(isset($obj['savebutton']))
				{
					$UpdateRecord = $pdo->prepare("UPDATE product_segment_packsize_ch SET PackSizeRecID=:updatedPackSize WHERE RecID=:key ");
					$UpdateRecord->bindValue('updatedPackSize',$updatedPackSize);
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
				header("Location:ProductSegmentNew.php?ProductSegmentRecID=$ProductSegmentRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='ProductSegmentNew.php?ProductSegmentRecID=$ProductSegmentRecID&Edit=$Edit';</script>";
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
	<li class="breadcrumb-item"><a href="../ProductSegment/ProductSegmentView.php">Product Segment</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-package text-primary"></i><strong class="h5"> Product Segment </strong>
				<div class="card-actions">
					<button onClick="window.location='../ProductSegment/ProductSegmentView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="ProductSegmentNewForm" method="post" action="ProductSegment_PackSize.php?Edit=<?php echo $Edit;?>&ProductSegmentRecID=<?php echo $ProductSegmentRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
				<br/>
			<div class="col-md-12" style="padding-left:2%;">
			<?php if($ProductSelectionRequired==1){ $ProductSelectionRequired='YES'; }else{ $ProductSelectionRequired='NO';} ?>
		
		<div class="row" >
	<div class="col-sm-2">
		<div class="callout callout-info">
			<small class="text-muted">Product Segment</small>
			<br>
			<strong class="h5"><?php echo $ProductSegment;?></strong>
			<div class="chart-wrapper">
				<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
			</div>
		</div>
	</div>
	<div class="col-sm-2" >
		<div class="callout callout-success">
			<small class="text-muted">Product Selection Required</small>
			<br>
			<strong class="h5"><?php echo $ProductSelectionRequired;?></strong>
			<div class="chart-wrapper">
			
			</div>
		</div>

							    
</div>

			<br/>	
						<div class="col-md-12">
							<div class="form-group" align="center">
							<div style="width:80%;">
								<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
								<thead>
								<tr>
								<th>Pack size</th>
								<th >Action</th>
								</tr>
								</thead>
								<tbody>
								<tr>
								<td align="center" >
								<select id="PackSizeRecID" name="PackSizeRecID" class="form-control" style="width:60%">
											<option value="-1">SELECT</option>
											   <?php 
											   $pdo = Database::connect();
												$PackSizeQry=$pdo->prepare("SELECT PS.RecID,PackSize,Abbrevation,UnitSize FROM pack_size PS
																				 LEFT JOIN uom U ON U.RecID=PS.UOMRecID
																				 WHERE PS.RecID!=-1"); 
												$PackSizeQry->execute();
												$Result=$PackSizeQry->fetchAll();
												foreach ($Result as $row)
												{
													$SPackSizeRecID=$row['RecID'];
													$PackSize     =$row['PackSize'];
													$UnitOfMeasure=$row['Abbrevation'];
													$UnitSize	  =$row['UnitSize'];
													
												?>			
												<option value="<?php echo $SPackSizeRecID;?>"><?php if($PackSize>1 && $UnitSize>1)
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
											</select><label style="display:inline; color:#FF0000">*</label> 
											</td>
								<td align="center">
								<button type="submit" class="btn btn-success btn-sm" name="Add" id="Add" value="Add" 
								<?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="return Packsizechildvalidation();" >Add
								</button>
								</td>
								</tr>
								<?php 
								$SelectPGPSDetails	= "SELECT pgpc.RecID,ps.PackSize,pgpc.PacksizeRecID,U.Abbrevation,ps.UnitSize
													   FROM product_segment_packsize_ch pgpc
													   LEFT JOIN pack_size ps ON ps.RecID= pgpc.PacksizeRecID
													   LEFT JOIN uom U ON U.RecID= ps.UOMRecID
													   WHERE pgpc.ProductSegmentRecID=$ProductSegmentRecID";
								$SelectPGPSDetailsQry = $pdo->prepare($SelectPGPSDetails);
								$SelectPGPSDetailsQry->execute();
								$SelectPGPSDetailsQryDS	= $SelectPGPSDetailsQry->fetchAll();
								$SrNo=1;
								foreach($SelectPGPSDetailsQryDS as $row1)
								{
								$RecID				= $row1['RecID'];
								$vPackSize			= $row1['PackSize'];
								$vPackSizerecid			= $row1['PacksizeRecID'];
								$vUnitOfMeasure		= $row1['Abbrevation'];
								$vUnitSize			= $row1['UnitSize'];
								
								
								
								?>
								<tr>
									
			
									<td id="Viewtd" style="text-align:center" width="60%">
									<select id="<?php echo "PackSizeTxt".$SrNo?>" name="PackSizeDetails[<?php echo $RecID ?>][packsize]" 
									class="form-control" style="width:60%;display:none" >
											<option value="-1">SELECT</option>
											   <?php 
											   $pdo = Database::connect();
												$PackSizeQry=$pdo->prepare("SELECT PS.RecID,PackSize,UnitOfMeasure,UnitSize,Abbrevation FROM pack_size PS
																				 LEFT JOIN uom U ON U.RecID=PS.UOMRecID
																				 WHERE PS.RecID!=-1"); 
												$PackSizeQry->execute();
												$Result=$PackSizeQry->fetchAll();
												foreach ($Result as $row)
												{
													$SPackSizeRecID=$row['RecID'];
													$PackSize=$row['PackSize'];
													$UnitOfMeasure=$row['Abbrevation'];
													$UnitSize=$row['UnitSize'];
													
												?>			
												<option value="<?php echo $SPackSizeRecID;?>" <?php if($SPackSizeRecID==$vPackSizerecid) {?> selected="selected" <?php }?> >											
												<?php if($PackSize>1 && $UnitSize>1)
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
											</select><label  style="color:#FF0000;display:none" id="<?php echo "PackSizeStar".$SrNo ?>" style="display:none">*</label>
									<label style="width:90% ; font-weight:200"    id="<?php echo "PackSizeLbl".$SrNo?>"><?php if($vPackSize>1 && $vUnitSize>1)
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
									<td id="Viewtd" style="text-align:center">											
									
									
									<button type="submit"  name="PackSizeDetails[<?php echo $RecID ?>][savebutton]"  
									id="<?php echo "savebutton".$SrNo?>" 
									class="btn btn-outline-success btn-sm"  style="display:none;" onClick="return hideThisPackSizeDetailsSaveButton(<?php echo $SrNo ?>);" >
									<span class="fa fa-check"></span> 
									</button>
								
									<button type="button" name="PackSizeDetails[<?php echo $RecID ?>][cancelbutton]" 
									id="<?php echo "cancelbutton".$SrNo?>" 
									class="btn btn-outline-danger btn-sm"   style="display:none;" onClick="return CancelPackSizeDetailsEdit(<?php echo $SrNo ?>);"
									 data-toggle="tooltip" data-placement="top" title="Cancel" >
									<span class="fa fa-remove" ></span>
									</button>&nbsp;
								
									
									
								<?php 
								/**************************Hide Delete button check*************************************************/
								$SelectProductRecIDTxt = "SELECT RecID FROM product WHERE ProductSegmentRecID=:ProductSegmentRecID";
								$SelectProductRecIDQry = $pdo->prepare($SelectProductRecIDTxt);
								$SelectProductRecIDQry->bindValue('ProductSegmentRecID', $ProductSegmentRecID);
								$SelectProductRecIDQry->execute();
								$count = $SelectProductRecIDQry->rowCount();
		
								if($count > 0)
								{
									$SelectProductRecIDQryDS	= $SelectProductRecIDQry->fetchAll();
									foreach($SelectProductRecIDQryDS as $row)
									{	
										$ProductRecID		= $row['RecID'];
									
										$SelectProductPackSizeTxt = "SELECT PacksizeRecID FROM product_packsize_ch WHERE ProductRecID=:ProductRecID";
										$SelectProductPackSizeQry = $pdo->prepare($SelectProductPackSizeTxt);
										$SelectProductPackSizeQry->bindValue('ProductRecID', $ProductRecID);
										$SelectProductPackSizeQry->execute();
										$SelectProductPackSizeQryDS	= $SelectProductPackSizeQry->fetchAll(PDO::FETCH_ASSOC);
										
										//$SelectProductPackSizeQryDS	= $SelectProductPackSizeQry->fetchAll();
										//print_r($SelectProductPackSizeQryDS);
										
										// $result = array_values(array_column($SelectProductPackSizeQryDS, 'PacksizeRecID'));
										//print_r($result);
										
										foreach($SelectProductPackSizeQryDS as $row)
										{
											$Array1[] = $row['PacksizeRecID'];
										}
										
										/*foreach($SelectProductPackSizeQryDS as $row)
										{	
										$PSRecID		= $row['PacksizeRecID'];
										echo $ProductRecID;*/
										/*echo '<br/>';
										echo $vPackSizerecid;
										echo '<br/>';
										*/
										
										//echo $vPackSizerecid;
										/*****************************************************************************/
										//}
									 }
								 }
								
								?>
									<button type="button" name="PackSizeDetails[<?php echo $RecID ?>][editbutton]" 
									id="<?php echo "editbutton".$SrNo?>"
									 class="btn btn-outline-primary btn-sm" onClick="return editPackSizeDetailschk(<?php echo $SrNo ?>);"  data-toggle="tooltip" 
									data-placement="top" title="Edit" 
									<?php  foreach($Array1 as $key => $value){ if(($vPackSizerecid) ==$value &&( $Edit!='')){?>
											 disabled="disabled" <?php }} ?> >
									<i class="fa fa-pencil " ></i>
									</button>&nbsp;
									
									<button type="submit" name="PackSizeDetails[<?php echo $RecID ?>][deletebutton]" 
									id="<?php echo "deletebutton".$SrNo?>"
									 class="btn btn-outline-danger btn-sm"  data-toggle="tooltip" 
									data-placement="top" title="Delete" 
									<?php  foreach($Array1 as $key => $value){ if(($vPackSizerecid) ==$value &&( $Edit!='')){?>
											 disabled="disabled" <?php }} ?> >
									<i class="fa fa-trash " ></i>
									</button>&nbsp;
									
									</td>
								</tr>
								<?php
								$SrNo++;
										/*********hide delete*****/
										
									/*else
									{?>
									<button type="submit" name="PackSizeDetails[<?php echo $RecID ?>][deletebutton]" 
									id="<?php echo "deletebutton".$SrNo?>"
									 class="btn btn-outline-danger"  data-toggle="tooltip" 
									data-placement="top" title="Delete"  >
									<i class="fa fa-trash " ></i>
									</button>&nbsp;
									<?php } 	
							/**********hide delete***/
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
<script src="../../js/custom/ProductGroup.js"></script>