<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$ProductGroupRecID	= $_GET['ProductGroupRecID'];


if($ProductGroupMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ProductGroup = '';
$CompanyRecID = 0;
$$Array1[]='';
$valid=0;
$PSRecID=0;


	
	
	
if(isset($_POST['save']))
{
	$CheckPackSizeCount = "SELECT count(*) as COUNT FROM product_group_packsize_ch WHERE ProductGroupRecID=:ProductGroupRecID";
	$CheckPackSizeCountQry = $pdo->prepare($CheckPackSizeCount);
	$CheckPackSizeCountQry->bindValue('ProductGroupRecID', $ProductGroupRecID);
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
			   header("Location:ProductGroupView.php");
			 }
			else
			 {
			  echo "<script>window.location.href='ProductGroupView.php';</script>";
			 }		
	
	}

}

if(isset($_POST['Add']))
{
$PackSizeRecID = $_POST['PackSizeRecID'];


		
			$UniquenessCheck	= checkDouubleDuplicate('product_group_packsize_ch','ProductGroupRecID','PacksizeRecID',$ProductGroupRecID,$PackSizeRecID,'ProductGroupRecID',-1);
		
		
				if($UniquenessCheck==TRUE)
				{
					$Error = "Product Pack Size already present";
					$valid=0;
				}
				else
				{
		
						$insert_query="INSERT INTO product_group_packsize_ch (ProductGroupRecID,PacksizeRecID) VALUES(:ProductGroupRecID,:PackSizeRecID)";
						
						$iq = $pdo->prepare($insert_query);
						$iq->bindValue('ProductGroupRecID', $ProductGroupRecID);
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
				$DeleteRecord	= $pdo->prepare("DELETE FROM product_group_packsize_ch WHERE RecID=:key");
				$DeleteRecord->bindValue('key',$key);
				$DeleteRecord->execute();
	
			}
			
			$UniquenessCheck	= checkDouubleDuplicate('product_group_packsize_ch','ProductGroupRecID','PacksizeRecID',$ProductGroupRecID,$updatedPackSize,'RecID',$key);
			
			if($UniquenessCheck==TRUE)
			{
				$Error = "Product Pack Size already present";
				$valid=0;
			}
			else
			{
				if(isset($obj['savebutton']))
				{
					$UpdateRecord = $pdo->prepare("UPDATE product_group_packsize_ch SET PackSizeRecID=:updatedPackSize WHERE RecID=:key ");
					$UpdateRecord->bindValue('updatedPackSize',$updatedPackSize);
					$UpdateRecord->bindValue('key',$key);
					$UpdateRecord->execute();
				}
			}
		}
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
	<li class="breadcrumb-item"><a href="../ProductGroup/ProductGroupView.php">Product Group</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-package text-primary"></i><strong class="h5"> Product Group </strong>
				<div class="card-actions">
					<button onClick="window.location='../ProductGroup/ProductGroupView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="ProductGroupNewForm" method="post" action="ProductGroup_PackSize.php?Edit=<?php echo $Edit;?>&ProductGroupRecID=<?php echo $ProductGroupRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-12">
							<div class="form-group" align="center">
							<div style="width:50%;">
								<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
								<thead>
								<tr >
								<th>Pack size</th>
								<th >Action</th>
								</tr>
								</thead>
								<tbody>
								<tr>
								<td align="center"><select id="PackSizeRecID" name="PackSizeRecID" class="form-control" style="width:60%">
											<option value="-1">SELECT</option>
											   <?php 
											   $pdo = Database::connect();
												$PackSizeQry=$pdo->prepare("SELECT RecID,PackSize FROM pack_size
																				 WHERE RecID!=-1"); 
												$PackSizeQry->execute();
												$Result=$PackSizeQry->fetchAll();
												foreach ($Result as $row)
												{
													$SPackSizeRecID=$row['RecID'];
													$PackSize=$row['PackSize'];
													
												?>			
												<option value="<?php echo $SPackSizeRecID;?>"><?php echo $PackSize;?></option>
												<?php	
												}
												?>
											</select><font color="#FF0000">*</font></td>
								<td align="center">
								<button type="submit" class="btn btn-success" name="Add" id="Add" value="Add" 
								<?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="return Packsizechildvalidation();" >Add
								</button>
								</td>
								</tr>
								<?php 
								$SelectPGPSDetails	= "SELECT pgpc.RecID,ps.PackSize,pgpc.PacksizeRecID 
													   FROM product_group_packsize_ch pgpc
													   LEFT JOIN pack_size ps ON ps.RecID= pgpc.PackSizeRecID
													   WHERE pgpc.ProductGroupRecID=$ProductGroupRecID";
								$SelectPGPSDetailsQry = $pdo->prepare($SelectPGPSDetails);
								$SelectPGPSDetailsQry->execute();
								$SelectPGPSDetailsQryDS	= $SelectPGPSDetailsQry->fetchAll();
								$SrNo=1;
								foreach($SelectPGPSDetailsQryDS as $row1)
								{
								$RecID				= $row1['RecID'];
								$vPackSize			= $row1['PackSize'];
								$vPackSizerecid			= $row1['PacksizeRecID'];
								
								
								
								?>
								<tr>
									
			
									<td id="Viewtd" style="text-align:center" width="60%">
									<select id="<?php echo "PackSizeTxt".$SrNo?>" name="PackSizeDetails[<?php echo $RecID ?>][packsize]" 
									class="form-control" style="width:60%;display:none" >
											<option value="-1">SELECT</option>
											   <?php 
											   $pdo = Database::connect();
												$PackSizeQry=$pdo->prepare("SELECT RecID,PackSize FROM pack_size
																				 WHERE RecID!=-1"); 
												$PackSizeQry->execute();
												$Result=$PackSizeQry->fetchAll();
												foreach ($Result as $row)
												{
													$SPackSizeRecID=$row['RecID'];
													$PackSize=$row['PackSize'];
													
												?>			
												<option value="<?php echo $SPackSizeRecID;?>"><?php echo $PackSize;?></option>
												<?php	
												}
												?>
											</select><label style="color:#FF0000;display:none" id="<?php echo "PackSizeStar".$SrNo ?>" style="display:none">*</label>
									<label style="width:90% ; font-weight:200"    id="<?php echo "PackSizeLbl".$SrNo?>"><?php echo $vPackSize ?></label>
									</td>
									<td id="Viewtd" style="text-align:center">											
									
									
									<button type="submit"  name="PackSizeDetails[<?php echo $RecID ?>][savebutton]"  
									id="<?php echo "savebutton".$SrNo?>" 
									class="btn btn-outline-success btn-xs"  style="display:none;" onClick="return hideThisPackSizeDetailsSaveButton(<?php echo $SrNo ?>);" >
									<span class="fa fa-check"></span> 
									</button>
								
									<button type="button" name="PackSizeDetails[<?php echo $RecID ?>][cancelbutton]" 
									id="<?php echo "cancelbutton".$SrNo?>" 
									class="btn btn-outline-danger btn-xs"   style="display:none;" onClick="return CancelPackSizeDetailsEdit(<?php echo $SrNo ?>);"
									 data-toggle="tooltip" data-placement="top" title="Cancel" >
									<span class="fa fa-remove" style="color:red"></span>
									</button>&nbsp;
								
									<button type="button" name="PackSizeDetails[<?php echo $RecID ?>][editbutton]" 
									id="<?php echo "editbutton".$SrNo?>"
									 class="btn btn-outline-primary" onClick="return editPackSizeDetailschk(<?php echo $SrNo ?>);"  data-toggle="tooltip" 
									data-placement="top" title="Edit">
									<i class="fa fa-pencil " ></i>
									</button>&nbsp;
									
								<?php 
								/**************************Hide Delete button check*************************************************/
								$SelectProductRecIDTxt = "SELECT RecID FROM product WHERE ProductGroupRecID=:ProductGroupRecID";
								$SelectProductRecIDQry = $pdo->prepare($SelectProductRecIDTxt);
								$SelectProductRecIDQry->bindValue('ProductGroupRecID', $ProductGroupRecID);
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
										print_r($SelectProductPackSizeQryDS);
										
										// $result = array_values(array_column($SelectProductPackSizeQryDS, 'PacksizeRecID'));
										//print_r($result);
										foreach($SelectProductSegment1QryDS as $row)
										{
										$Array1[] = $row['ProductSegmentRecID'];
										}
										/*foreach($SelectProductPackSizeQryDS as $row)
										{	
										$PSRecID		= $row['PacksizeRecID'];
										echo $ProductRecID;*/
										/*echo '<br/>';
										echo $vPackSizerecid;
										echo '<br/>';
										*/
										
										echo $vPackSizerecid;
								/*****************************************************************************/
										}
									 }
									}
								
								?>
									<?php 
									
									if ((in_array($vPackSizerecid, $SelectProductPackSizeQryDS))  )
									{ 
									?>
									
									<button type="submit" name="PackSizeDetails[<?php echo $RecID ?>][deletebutton]" 
									id="<?php echo "deletebutton".$SrNo?>"
									 class="btn btn-outline-danger"  data-toggle="tooltip" 
									data-placement="top" title="Delete" 
									<?php  /*if (in_array($vPackSizerecid, $SelectProductPackSizeQryDS,TRUE))
									*/
											if(isset($row['PacksizeRecID'])==$vPackSizerecid) { ?> disabled="disabled" <?php } ?> >
									<i class="fa fa-trash " ></i>
									</button>&nbsp;
									<?php }?>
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