<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$ProductRecID		= $_GET['ProductRecID'];


if($ProductMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ProductName = $ProductGroupRecID = $ProductSegmentRecID = $ProductSegment=$CompanyRecID='';
$valid=0;
$ProductCountDocIndex=$ProductCountRS=$ProductCountPackSize=$UnitSaleAllowed=0;

$Hide=0;


	$checkProductInRetailSaleQry	= $pdo->prepare("SELECT count(ProductRecID) as ProductCount FROM retail_sale_ch rsc
														 WHERE rsc.ProductRecID=:ProductRecID");
	$checkProductInRetailSaleQry->bindValue('ProductRecID',$ProductRecID);
	$checkProductInRetailSaleQry->execute();
	$checkProductInRetailSaleQryDS	= $checkProductInRetailSaleQry->fetch();
	$ProductCountRS				    = $checkProductInRetailSaleQryDS['ProductCount'];
	
	$checkProductInDocIndexQry	= $pdo->prepare("SELECT count(ch.ProductRecID) as ProductCount 
												FROM document_index_ch2 di
												LEFT JOIN product_packsize_ch ch ON ch.RecID=di.ProductRecID
												 WHERE ch.ProductRecID=:ProductRecID");
	$checkProductInDocIndexQry->bindValue('ProductRecID',$ProductRecID);
	$checkProductInDocIndexQry->execute();
	$checkProductInDocIndexQryDS	= $checkProductInDocIndexQry->fetch();
	$ProductCountDocIndex		    = $checkProductInDocIndexQryDS['ProductCount'];
	
	
	$checkProductInPackSizeChildQry	= $pdo->prepare("SELECT count(ProductRecID) as ProductCount 
												FROM product_packsize_ch ppc
												 WHERE ProductRecID=:ProductRecID");
	$checkProductInPackSizeChildQry->bindValue('ProductRecID',$ProductRecID);
	$checkProductInPackSizeChildQry->execute();
	$checkProductInPackSizeChildQryDS	= $checkProductInPackSizeChildQry->fetch();
	$ProductCountPackSize		   		= $checkProductInPackSizeChildQryDS['ProductCount'];


if($Edit !='')
{
	$SelectProduct	= $pdo->prepare("SELECT * FROM product WHERE RecID=:ProductRecID");
	$SelectProduct->bindValue('ProductRecID',$ProductRecID);
	$SelectProduct->execute();
	$SelectProductDS		= $SelectProduct->fetch();
	$ProductName			= $SelectProductDS['ProductName'];
	$ProductSegmentRecID	= $SelectProductDS['ProductSegmentRecID'];
	$CompanyRecID			= $SelectProductDS['CompanyRecID'];

	
	
	
}

if(isset($_POST['save']))
{
	$ProductName 			= trim($_POST['ProductName']);
	
	if($ProductCountDocIndex>0)
	{
	$Hide=1;
	}
	
	if($ProductCountRS>0 || $ProductCountDocIndex>0 || $ProductCountPackSize>0)
	{
		$ProductSegmentRecID	= $ProductSegmentRecID;
		$CompanyRecID			= $CompanyRecID;
	}
	else
	{
		$ProductSegmentRecID =trim($_POST['ProductSegmentRecID']);
		$CompanyRecID		= trim($_POST['CompanyRecID']);
		$Hide=0;
	}
	$OldProductSegmentRecID	= trim($_POST['OldProductSegment']);
	
	$OldCompanyRecID=trim($_POST['OldCompany']);
	
	
	

	if($ProductName=='')
	{
		$Error = "Enter Name";
		$valid=0;
	}
	
	else if($ProductSegmentRecID=='')
	{
		$Error = "Select Product Segment";
		$valid=0;
	}
	else if($CompanyRecID=='')
	{
		$Error = "Select Company";
		$valid=0;
	}
	else
	{
		//Uniqueness check
		if($ProductRecID=='')
		{
			$UniquenessCheckCode	= checkDuplicate('product','ProductName',$ProductName,'RecID',-1);
		}
		else
		{
			$UniquenessCheckCode	= checkDuplicate('product','ProductName',$ProductName,'RecID',$ProductRecID);
		}
		
		if($UniquenessCheckCode==TRUE)
		{
			$Error = "Product Name already present";
			$valid=0;
		}
		else
		{
			if($ProductRecID=='')//Insert
			{
				$Active = 1;
				
				$insert_query="INSERT INTO product(ProductName,ProductSegmentRecID,CompanyRecID) 
									VALUES(:ProductName,:ProductSegmentRecID,:CompanyRecID)";
				
				$iq = $pdo->prepare($insert_query);
				$iq->bindValue('ProductName', $ProductName);
				$iq->bindValue('ProductSegmentRecID', $ProductSegmentRecID);
				$iq->bindValue('CompanyRecID', $CompanyRecID);
				$iq->execute();
				$ProductRecID = $pdo->lastInsertId();
				$Error = '';
				
				if(!headers_sent())	
				{
				if($Edit=='') { $Edit=1;} 
					header("Location:Product_PackSize.php?ProductRecID=$ProductRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID&Hide=$Hide");
				}
				else
				{
					echo "<script>window.location.href='Product_PackSize.php?ProductRecID=$ProductRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID&Hide=$Hide';</script>";
				}	

				
				
			}
			else if($ProductRecID!='')//Update
			{
					
					$update_query="UPDATE product set ProductName=:ProductName,ProductSegmentRecID=:ProductSegmentRecID ,CompanyRecID=:CompanyRecID
										WHERE RecID=:ProductRecID";
					$uq = $pdo->prepare($update_query);
					$uq->bindValue('ProductRecID', $ProductRecID);	
					$uq->bindValue('ProductName', $ProductName);
					$uq->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
					$uq->bindValue('CompanyRecID',$CompanyRecID);
					$uq->execute();
					$Error = '';
					
					if(!headers_sent())	
					{
					if($Edit=='') { $Edit=1;} 
						header("Location:Product_PackSize.php?ProductRecID=$ProductRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID&Hide=$Hide");
					}
					else
					{
						echo "<script>window.location.href='Product_PackSize.php?ProductRecID=$ProductRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID&Hide=$Hide';</script>";
					}	
				
			}
			
		/*	$fetchProductSegment="SELECT ps.RecID FROM productsegment ps

									LEFT JOIN product_segment_packsize_ch ppc ON ppc.PacksizeRecID=ps.RecID
									WHERE ppc.ProductSegmentRecID=:ProductSegmentRecID";
			$fetchProductSegmentQry = $pdo->prepare($fetchProductSegment);
			$fetchProductSegmentQry->bindValue('ProductSegmentRecID', $ProductSegmentRecID);	
			$fetchProductSegmentQry->execute();
			$fetchProductSegmentQryDS		= $fetchProductSegmentQry->fetch();
			$ProductSegment					= $fetchProductSegmentQryDS['RecID'];
			*/
			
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
	<li class="breadcrumb-item"><a href="../Product/ProductView.php">Product</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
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
			
			
			<form id="ProductNewForm" method="post" action="ProductNew.php?Edit=<?php echo $Edit;?>&ProductRecID=<?php echo $ProductRecID; ?>&ProductSegmentRecID=<?php echo $ProductSegmentRecID ?>&Hide=<?php echo $Hide ?>" enctype="multipart/form-data">
			<input type="hidden" name="OldProductSegment" id="OldProductSegment" value="<?php echo $ProductSegmentRecID ?>" />
			<input type="hidden" name="OldCompany" id="OldCompany" value="<?php echo $CompanyRecID ?>" />
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-6">
							
							
							<div class="form-group ">
								<label class="form-control-label" for="ProductName">Name <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="ProductName" name="ProductName" placeholder="Name" value="<?php echo $ProductName;?>"  onKeyPress="return NoSpecialCharValidation();" required  oninvalid="toastr.error('Enter Name!','',{'closeButton':'true'});" tabindex="2" 
								<?php if(($ProductCountRS>0 || $ProductCountDocIndex>0)){?>
								readonly="readonly" <?php }?>>
							</div>
							
							
							
							
						
							<div class="form-group ">
								<label class="form-control-label" for="ProductSegmentRecID">Product Segment <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="ProductSegmentRecID" id="ProductSegmentRecID" required oninvalid="toastr.error('Select Product Segment!','',{'closeButton':'true'});" 
								<?php if(($ProductCountRS>0 || $ProductCountDocIndex>0 || $ProductCountPackSize>0)){?>
								 disabled="disabled" <?php }?>>
								<option value="">SELECT</option>
								<?php
								$SelectPSQry = $pdo->prepare("SELECT * FROM productsegment ORDER BY ProductSegment");
								$SelectPSQry->execute();
								$SelectPSQryDS = $SelectPSQry->fetchAll();
								foreach($SelectPSQryDS as $rrow)
								{
									$URecID			= $rrow['RecID'];
									$UProductSegment	= $rrow['ProductSegment'];
								?>
								<option value="<?php echo $URecID;?>" <?php if($URecID==$ProductSegmentRecID){?> selected="selected"<?php }?>><?php echo $UProductSegment;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							
							<div class="form-group ">
								<label class="form-control-label" for="CompanyRecID">Company Unit <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="CompanyRecID" id="CompanyRecID" required oninvalid="toastr.error('Select Company Unit!','',{'closeButton':'true'});" 
								<?php if(($ProductCountRS>0 || $ProductCountDocIndex>0 || $ProductCountPackSize>0)){?>
								 disabled="disabled" <?php }?>>
								<option value="">SELECT</option>
								<?php
								$SelectCQry = $pdo->prepare("SELECT RecID,CompanyAlias FROM company_unit ORDER BY CompanyAlias");
								$SelectCQry->execute();
								$SelectCQryDS = $SelectCQry->fetchAll();
								foreach($SelectCQryDS as $rrow)
								{
									$CRecID			= $rrow['RecID'];
									$CCompanyAliasName	= $rrow['CompanyAlias'];
								?>
								<option value="<?php echo $CRecID;?>" <?php if($CRecID==$CompanyRecID){?> selected="selected"<?php }?>><?php echo $CCompanyAliasName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							

							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="save" id="save" value="save" <?php if($Edit==2){?> disabled="disabled" <?php }?> ><i class="fa fa-check" ></i> Next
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

<script>

</script>