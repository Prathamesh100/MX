<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 			= '';
$Edit			= $_GET['Edit'];
$ProductSegmentRecID	= $_GET['ProductSegmentRecID'];

/*
if($RegionMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}
*/
$OldProductSegment =$OldProductSegmentAlias= '';
$ProductSelectionRequired=0;
$valid=0;
$ProductSegmentGroupRecID=$TargetTypeRecID= $TargetRate='';

if($Edit !='')
{

	$SelectProductSegmentQry	= $pdo->prepare("SELECT * FROM productsegment WHERE RecID=:ProductSegmentRecID");
	$SelectProductSegmentQry->bindValue('ProductSegmentRecID',$ProductSegmentRecID);
	$SelectProductSegmentQry->execute();
	$SelectProductSegmentQryDS	= $SelectProductSegmentQry->fetch();
	$OldProductSegment				= $SelectProductSegmentQryDS['ProductSegment'];
	$OldProductSegmentAlias			= $SelectProductSegmentQryDS['ProductSegmentAlias'];
	$ProductSegmentGroupRecID	    = $SelectProductSegmentQryDS['ProductSegmentGroupRecID'];
	$TargetTypeRecID			    = $SelectProductSegmentQryDS['TargetTypeRecID'];
	$TargetRate					    = $SelectProductSegmentQryDS['TargetRate'];
	$ProductSelectionRequired	    = $SelectProductSegmentQryDS['ProductSelectionRequired'];
}

if(isset($_POST['save']))
{
	$ProductSegment = trim($_POST['ProductSegment']);
	$ProductSegment = trim($_POST['ProductSegment']);
	$ProductSegmentAlias = trim($_POST['ProductSegmentAlias']);
	$ProductSegmentGroupRecID	= trim($_POST['ProductSegmentGroupRecID']);
	$TargetTypeRecID			= trim($_POST['TargetTypeRecID']);
	$TargetRate					= trim($_POST['TargetRate']);
	
	$OldProductSegment = trim($_POST['OldProductSegment']);
	if(isset($_POST['ProductSelectionRequired']))
	{
	$ProductSelectionRequired=1;
	}
	else
	{
	$ProductSelectionRequired=0;
	}

	
	 if($ProductSegment=='')
	{
		$Error = "Enter Product Segment";
		$valid=0;
	}
	else if($ProductSegmentGroupRecID=='')
	{
		$Error = "Select Product Segment Group";
		$valid=0;
	}
	else if($TargetTypeRecID=='')
	{
		$Error = "Select Target Type";
		$valid=0;
	}
	else if($ProductSegmentGroupRecID==3 && $TargetTypeRecID!=1)
	{
		$Error = "Incorrect Target Type for Selected Product Segment Group";
		$valid=0;
	}
	else if($TargetTypeRecID==1 && $TargetRate<1)
	{
		$Error = "Enter Valid Target Rate";
		$valid=0;
	}
	else
	{
		//Check Product Group uniqueness
		if($ProductSegment=='')
		{
			$UniquenessCheck	= checkDuplicate('productsegment','ProductSegment',$ProductSegment,'RecID',-1);
		}
		else
		{
			$UniquenessCheck	= checkDuplicate('productsegment','ProductSegment',$ProductSegment,'RecID',$ProductSegmentRecID);
		}	
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "Product Segment already present";
			$valid=0;
		}
		else
		{
			if($ProductSegmentRecID=='')//Insert
			{
				$insert_query="INSERT INTO productsegment (ProductSegment,ProductSelectionRequired,ProductSegmentAlias,ProductSegmentGroupRecID,TargetTypeRecID,TargetRate) VALUES(:ProductSegment,:ProductSelectionRequired,:ProductSegmentAlias,:ProductSegmentGroupRecID,:TargetTypeRecID,:TargetRate)";
				
				$iq = $pdo->prepare($insert_query);
				$iq->bindValue('ProductSegment', $ProductSegment);
				$iq->bindValue('ProductSegmentAlias', $ProductSegmentAlias);
				$iq->bindValue('ProductSelectionRequired', $ProductSelectionRequired);
				$iq->bindValue('ProductSegmentGroupRecID', $ProductSegmentGroupRecID);
				$iq->bindValue('TargetTypeRecID', $TargetTypeRecID);
				$iq->bindValue('TargetRate', $TargetRate);
				$iq->execute();
				$ProductSegmentRecID =  $pdo->lastInsertId();
				$Error = '';
				
				if(!headers_sent())	
						{
						if($Edit=='') {$Edit=1;}
							header("Location:ProductSegment_PackSize.php?ProductSegmentRecID=$ProductSegmentRecID&Edit=1");
						}
						else
						{
							echo "<script>window.location.href='ProductSegment_PackSize.php?ProductSegmentRecID=$ProductSegmentRecID&Edit=1';</script>";
						}	
						
			}
			else if($ProductSegmentRecID!='')//Update
			{
		
					$checkProductSegmentQry	= $pdo->prepare("SELECT count(*) as ProductCount FROM product p
															LEFT JOIN productsegment ps ON ps.RecID=p.ProductSegmentRecID
															 WHERE ps.ProductSegment=:OldProductSegment");
					$checkProductSegmentQry->bindValue('OldProductSegment',$OldProductSegment);
					$checkProductSegmentQry->execute();
					$checkProductSegmentQryDS	= $checkProductSegmentQry->fetch();
					$ProductCount				= $checkProductSegmentQryDS['ProductCount'];
			
			//$UniquenessCheck	= checkDuplicate('productsegment','ProductSegment',$ProductSegment,'RecID',$ProductSegmentRecID);
			
				if($ProductCount<=0 || $OldProductSegment==$ProductSegment)
				{
					$update_query="UPDATE productsegment set ProductSegment=:ProductSegment,ProductSelectionRequired=:ProductSelectionRequired,ProductSegmentAlias=:ProductSegmentAlias,
									ProductSegmentGroupRecID=:ProductSegmentGroupRecID,TargetTypeRecID=:TargetTypeRecID,TargetRate=:TargetRate
									 WHERE RecID=:ProductSegmentRecID";
					$uq = $pdo->prepare($update_query);
					$uq->bindValue('ProductSegmentRecID', $ProductSegmentRecID);	
					$uq->bindValue('ProductSegment', $ProductSegment);
					$uq->bindValue('ProductSegmentAlias', $ProductSegmentAlias);
					$uq->bindValue('ProductSelectionRequired', $ProductSelectionRequired);
					$uq->bindValue('ProductSegmentGroupRecID', $ProductSegmentGroupRecID);
					$uq->bindValue('TargetTypeRecID', $TargetTypeRecID);
					$uq->bindValue('TargetRate', $TargetRate);
					$uq->execute();
				//	$Error = '';
					
						if(!headers_sent())	
						{
						if($Edit=='') {$Edit=1;}
							header("Location:ProductSegment_PackSize.php?ProductSegmentRecID=$ProductSegmentRecID&Edit=1");
						}
						else
						{
							echo "<script>window.location.href='ProductSegment_PackSize.php?ProductSegmentRecID=$ProductSegmentRecID&Edit=1';</script>";
						}	
				}
				else
				{
					$Error = "Cannot Edit Product Segment. Already Present in Product Master";
					$valid=0;
				}
				
			}
			
				
		}
	}		
}

include('../../common/navigationbar.php');
?>

<script type="text/javascript">

</script>
<!--<style>
div.show-image {
    position: relative;
    float:left;
  
}
div.show-image:hover img{
    opacity:0.6;
}
div.show-image:hover button {
    display: block;
}
div.show-image button {
    position:absolute;
    display:none;
}

div.show-image button.delete {
    top:0;
    left:75%;
	background-color: Transparent;
}
</style>-->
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
				<i class="fa fa-product-hunt text-primary"></i><strong class="h5"> Product Segment </strong>
				<div class="card-actions">
					<button onClick="window.location='../ProductSegment/ProductSegmentView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="RegionNewForm" method="post" action="ProductSegmentNew.php?Edit=<?php echo $Edit;?>&ProductSegmentRecID=<?php echo $ProductSegmentRecID; ?>" enctype="multipart/form-data">
			<input type="hidden" name="OldProductSegment" id="OldProductSegment" value="<?php echo $OldProductSegment ?>" />
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-3">
							
							
							<div class="form-group ">
								<label class="form-control-label" for="ProductSegment">Product Segment <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="ProductSegment" name="ProductSegment" placeholder="Name" value="<?php echo $OldProductSegment;?>"   required  oninvalid="toastr.error('Enter Product Segment!','',{'closeButton':'true'});"  >
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="ProductSegmentAlias">Product Segment Alias<font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="ProductSegmentAlias" name="ProductSegmentAlias" placeholder="Alias" value="<?php echo $OldProductSegmentAlias;?>"  maxlength="7" required  oninvalid="toastr.error('Enter Product Segment Alias!','',{'closeButton':'true'});"  >
							</div>
							
							<div class="form-group" id="ProductSegmentGroupDiv">
								<label class="form-control-label" for="ProductSegmentGroupRecID"> Product Segment Group <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="ProductSegmentGroupRecID" id="ProductSegmentGroupRecID" required oninvalid="toastr.error('Select Product Segment Group!','',{'closeButton':'true'});" >
								<option value="">SELECT</option>
								<?php
								$SelectProductSegmentGroupQry = $pdo->prepare("SELECT * FROM productsegment_group ");
								$SelectProductSegmentGroupQry->execute();
								$SelectProductSegmentGroupQryDS = $SelectProductSegmentGroupQry->fetchAll();
								foreach($SelectProductSegmentGroupQryDS as $rrow)
								{
									$PSGRecID			= $rrow['RecID'];
									$ProductSegmentGroupName	= $rrow['ProductSegmentGroup'];
								?>
								<option value="<?php echo $PSGRecID;?>" <?php if($PSGRecID==$ProductSegmentGroupRecID){?> selected="selected"<?php }?>><?php echo $ProductSegmentGroupName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group" id="TargetTypeDiv">
								<label class="form-control-label" for="TargetTypeRecID"> Target Type <font style="color:#FF0000">*</font></label>
								<select class="form-control form-control" name="TargetTypeRecID" id="TargetTypeRecID" required oninvalid="toastr.error('Select Target Type!','',{'closeButton':'true'});">
								<option value="">SELECT</option>
								<?php
								$SelectTargetTypeQry = $pdo->prepare("SELECT * FROM target_type");
								$SelectTargetTypeQry->execute();
								$SelectTargetTypeQryDS = $SelectTargetTypeQry->fetchAll();
								foreach($SelectTargetTypeQryDS as $ttrow)
								{
									$TTRecID			= $ttrow['RecID'];
									$TargetTypeName	= $ttrow['TargetType'];
								?>
								<option value="<?php echo $TTRecID;?>" <?php if($TTRecID==$TargetTypeRecID){?> selected="selected"<?php }?>><?php echo $TargetTypeName;?></option>
								<?php
								}
								?>
								</select>
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="TargetRate">Target Rate <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="TargetRate" name="TargetRate" placeholder="Rate" value="<?php echo $TargetRate;?>"  >
							</div>
							
							
									<label class="form-control-label" for="ProductSelectionRequired"></label>
									<div class="form-group checkbox checkbox-info checkbox-square" >
										<input  type="checkbox" id="ProductSelectionRequired" name="ProductSelectionRequired" tabindex="4" value="<?php $ProductSelectionRequired;?>" 
										 <?php if($ProductSelectionRequired==1){ ?> checked="checked" <?php }?>
										<?php if($Edit==2){?> onclick="return false" <?php }?>  /><!-- -->
										<label for="ProductSelectionRequired" >Product Selection Required</label>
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