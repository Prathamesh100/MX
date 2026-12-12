<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$PriceListRecID		= $_GET['PriceListRecID'];
$Post=0;

if($PriceListTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$PriceListName ='';
$valid=0;
	
	$checkProductInPriceListChildQry	= $pdo->prepare("SELECT count(RecID) as ProductCount 
												FROM price_list_child ppc
												 WHERE PriceListHeaderRecID=:PriceListRecID");
	$checkProductInPriceListChildQry->bindValue('PriceListRecID',$PriceListRecID);
	$checkProductInPriceListChildQry->execute();
	$checkProductInPriceListChildQryDS	= $checkProductInPriceListChildQry->fetch();
	$ProductCountPriceList		   		= $checkProductInPriceListChildQryDS['ProductCount'];

	$checkProductInPacksizeMasterQry	= $pdo->prepare("SELECT COUNT(RecID) as PackSizeMasterCount
														 FROM product_packsize_ch ppc
														 WHERE ppc.RecID!='' AND ppc.Active=1 ");
	$checkProductInPacksizeMasterQry->bindValue('PriceListRecID',$PriceListRecID);
	$checkProductInPacksizeMasterQry->execute();
	$checkProductInPacksizeMasterQryDS	= $checkProductInPacksizeMasterQry->fetch();
	$PackSizeMasterCount		   		= $checkProductInPacksizeMasterQryDS['PackSizeMasterCount'];


if($Edit !='')
{
	$SelectPriceList	= $pdo->prepare("SELECT * FROM price_list_header WHERE RecID=:PriceListRecID");
	$SelectPriceList->bindValue('PriceListRecID',$PriceListRecID);
	$SelectPriceList->execute();
	$SelectPriceListDS		= $SelectPriceList->fetch();
	$PriceListName			= $SelectPriceListDS['PriceListName'];
	$Post					= $SelectPriceListDS['Post'];
	
}



if(isset($_POST['save']))
{
	$PriceListName 			= trim($_POST['PriceListName']);
	
	$SelectProductSeg	= $pdo->prepare("SELECT RecID,ProductSegment FROM productsegment ORDER BY ProductSegment LIMIT 1 ");
	$SelectProductSeg->execute();
	$SelectProductSegDS		= $SelectProductSeg->fetch();
	$ProductSegmentRecID	= $SelectProductSegDS['RecID'];

	if($PriceListName=='')
	{
		$Error = "Enter Price List Name";
		$valid=0;
	}
	else
	{
		//Uniqueness check
		if($PriceListRecID=='')
		{
			$UniquenessCheckCode	= checkDuplicate('price_list_header','PriceListName',$PriceListName,'RecID',-1);
		}
		else
		{
			$UniquenessCheckCode	= checkDuplicate('price_list_header','PriceListName',$PriceListName,'RecID',$PriceListRecID);
		}
		
		if($UniquenessCheckCode==TRUE)
		{
			$Error = "Price List Name already present";
			$valid=0;
		}
		else
		{
			if($PriceListRecID=='')//Insert
			{
				
				$SelectPostedCount	= $pdo->prepare("SELECT COUNT(RecID) as PostedCount FROM price_list_header WHERE Post=0");
				$SelectPostedCount->execute();
				$SelectPostedCountDS		= $SelectPostedCount->fetch();
				$PostedCount				= $SelectPostedCountDS['PostedCount'];
				
				
				if($PostedCount<=0)
				{
					$insert_query="INSERT INTO price_list_header(PriceListName) 
										VALUES(:PriceListName)";
					
					$iq = $pdo->prepare($insert_query);
					$iq->bindValue('PriceListName', $PriceListName);
					$iq->execute();
					$PriceListRecID = $pdo->lastInsertId();
					$Error = '';
					
					
					
					if($Edit!=2)
					{
					 $CallProcedure = $pdo->prepare("CALL GeneratePriceListChild(:PriceListHeaderRecID,:ProductSegmentRecID)");
					 $CallProcedure->execute(array(':PriceListHeaderRecID'=>$PriceListRecID,':ProductSegmentRecID'=>$ProductSegmentRecID));
					}
					if(!headers_sent())	
					{
					if($Edit=='') { $Edit=1;} 
						header("Location:PriceListProduct.php?PriceListRecID=$PriceListRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID");
					}
					else
					{
						echo "<script>window.location.href='PriceListProduct.php?PriceListRecID=$PriceListRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID';</script>";
					}	
				}
				else
				{
					$Error = "Previous Price List Transaction is not posted";
					$valid=0;
				}


			}
			else if($PriceListRecID!='')//Update
			{
				
					
					if($Edit!=2)
					{
						$CallProcedure = $pdo->prepare("CALL GeneratePriceListChild(:PriceListHeaderRecID,:ProductSegmentRecID)");
						$CallProcedure->execute(array(':PriceListHeaderRecID'=>$PriceListRecID,':ProductSegmentRecID'=>$ProductSegmentRecID));
					}
					
					if(!headers_sent())	
					{
					if($Edit=='') { $Edit=1;} 
						header("Location:PriceListProduct.php?PriceListRecID=$PriceListRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID");
					}
					else
					{
						echo "<script>window.location.href='PriceListProduct.php?PriceListRecID=$PriceListRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID';</script>";
					}	
				
			}
		}	
	}		
}


if(isset($_POST['postBtn']))
{
	
		$update_query="UPDATE price_list_header set Post=1 
						WHERE RecID=:PriceListRecID";
		$uq = $pdo->prepare($update_query);
		$uq->bindValue('PriceListRecID', $PriceListRecID);	
		$uq->execute();

	
		$CallProcedure = $pdo->prepare("CALL GenerateProductPacksizePriceListChild(:PriceListHeaderRecID)");
		$CallProcedure->execute(array(':PriceListHeaderRecID'=>$PriceListRecID));
	
	
	
	if(!headers_sent())	
	{
					
		header("Location:PriceListView.php");
	}
	else
	{
		echo "<script>window.location.href='PriceListView.php';</script>";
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
	<li class="breadcrumb-item"><a href="../PriceList/PriceListView.php">Price List</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-list-alt text-primary"></i><strong class="h5"> Price List </strong>
				
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						<?php if($Post==0 && $ProductCountPriceList>0)
						{ ?>
						<button type="submit"  name="postBtn" id="postBtn" <?php if($Edit!=2){?>class="btn btn-outline-danger btn-sm" <?php }else{?> class="btn btn-outline-secondary btn-sm" disabled="disabled" <?php }?> form="PriceListNewForm" onClick="return PriceListConfirmBoxMsg(<?php echo $ProductCountPriceList; ?>,<?php echo $PackSizeMasterCount; ?>);"><i class="fa fa-lock">&nbsp;Post</i></button>
						<?php }?>
						
					
					
						
					</div>
				</div>
				
				<div class="card-actions">
					<button onClick="window.location='../PriceList/PriceListView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="PriceListNewForm" method="post" action="PriceListNew.php?Edit=<?php echo $Edit;?>&PriceListRecID=<?php echo $PriceListRecID; ?>" enctype="multipart/form-data">
			<input type="hidden" name="CountCheck" id="CountCheck" />
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-6">
							
							
							<div class="form-group ">
								<label class="form-control-label" for="PriceListName">Price List Name <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="PriceListName" name="PriceListName" placeholder="Name" value="<?php echo $PriceListName;?>"  onKeyPress="return NoSpecialCharValidation();" required  oninvalid="toastr.error('Enter Price List Name!','',{'closeButton':'true'});" tabindex="2" 
								<?php if($ProductCountPriceList>0){?>
								readonly="readonly" <?php }?>>
							</div>

							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="save" id="save" value="save"  ><i class="fa fa-check" ></i> Next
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

<script src="../../js/custom/PriceList.js"></script>