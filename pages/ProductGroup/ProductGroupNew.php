<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 		= '';
$Edit		= $_GET['Edit'];
$PGRecID	= $_GET['PGRecID'];


if($ProductGroupMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ProductGroup = '';
$CompanyRecID = 0;
$valid=0;


if($Edit !='')
{
	$SelectProductGroup	= $pdo->prepare("SELECT * FROM product_group WHERE RecID=:PGRecID");
	$SelectProductGroup->bindValue('PGRecID',$PGRecID);
	$SelectProductGroup->execute();
	$SelectProductGroupDS	= $SelectProductGroup->fetch();
	$ProductGroup			= $SelectProductGroupDS['ProductGroup'];
	$CompanyRecID			= $SelectProductGroupDS['CompanyRecID'];
}

if(isset($_POST['save']))
{
	$ProductGroup = trim($_POST['ProductGroup']);
	

	
	if($ProductGroup=='')
	{
		$Error = "Enter Code";
		$valid=0;
	}
	else
	{
		//Check Product Group uniqueness
		
		
		if($PGRecID=='')
		{
			$UniquenessCheck	= checkDouubleDuplicate('product_group','CompanyRecID','ProductGroup',$CompanyRecID,$ProductGroup,'RecID',-1);
		}
		else
		{
			$UniquenessCheck	= checkDouubleDuplicate('product_group','CompanyRecID','ProductGroup',$CompanyRecID,$ProductGroup,'RecID',$PGRecID);
		}	
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "Product Group already present";
			$valid=0;
		}
		else
		{
			if($PGRecID=='')//Insert
			{
				$insert_query="INSERT INTO product_group (ProductGroup) VALUES(:ProductGroup)";
				
				$iq = $pdo->prepare($insert_query);
				$iq->bindValue('ProductGroup', $ProductGroup);
				$iq->execute();
				$PGRecID =  $pdo->lastInsertId();
				$Error = '';
			}
			else if($PGRecID!='')//Update
			{
				$update_query="UPDATE product_group set ProductGroup=:ProductGroup WHERE RecID=:PGRecID";
				$uq = $pdo->prepare($update_query);
				$uq->bindValue('PGRecID', $PGRecID);	
				$uq->bindValue('ProductGroup', $ProductGroup);
				$uq->execute();
				$Error = '';
			}
			
			if(!headers_sent())	
			{
				header("Location:ProductGroup_PackSize.php?ProductGroupRecID=$PGRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='ProductGroup_PackSize.php?ProductGroupRecID=$PGRecID&Edit=$Edit';</script>";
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
			
			
			<form id="ProductGroupNewForm" method="post" action="ProductGroupNew.php?Edit=<?php echo $Edit;?>&PGRecID=<?php echo $PGRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-6">
							<div class="form-group ">
								<label class="form-control-label" for="ProductGroup">Product Group <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="ProductGroup" name="ProductGroup" placeholder="Product Group" value="<?php echo $ProductGroup;?>"  onKeyPress="return checkAlphaNumeric();" required  oninvalid="toastr.error('Enter Product Group!','',{'closeButton':'true'});"  >
							</div>
							

							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="save" id="save" value="Next" <?php if($Edit==2){?> disabled="disabled" <?php }?> > Next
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