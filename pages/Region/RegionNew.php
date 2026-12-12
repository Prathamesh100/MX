<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 			= '';
$Edit			= $_GET['Edit'];
$RegionRecID	= $_GET['RegionRecID'];


if($RegionMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$RegionCode = $RegionName = '';
$valid=0;


if($Edit !='')
{
	$SelectRegion	= $pdo->prepare("SELECT * FROM region WHERE RecID=:RegionRecID");
	$SelectRegion->bindValue('RegionRecID',$RegionRecID);
	$SelectRegion->execute();
	$SelectRegionDS	= $SelectRegion->fetch();
	$RegionName	= $SelectRegionDS['RegionName'];
}

if(isset($_POST['save']))
{
	$RegionName = trim($_POST['RegionName']);
	

	
	 if($RegionName=='')
	{
		$Error = "Enter Name";
		$valid=0;
	}
	else
	{
		//Check Product Group uniqueness
	if($RegionRecID=='')
		{
			$UniquenessCheck	= checkDuplicate('region','RegionName',$RegionName,'RecID',-1);
		}
		else
		{
			$UniquenessCheck	= checkDuplicate('region','RegionName',$RegionName,'RecID',$RegionRecID);
		}	
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "Region Name already present";
			$valid=0;
		}
		else
		{
			if($RegionRecID=='')//Insert
			{
				$insert_query="INSERT INTO region (RegionName) VALUES(:RegionName)";
				
				$iq = $pdo->prepare($insert_query);
				$iq->bindValue('RegionName', $RegionName);
				$iq->execute();
				$Error = '';
			}
			else if($RegionRecID!='')//Update
			{
				$update_query="UPDATE region set RegionName=:RegionName WHERE RecID=:RegionRecID";
				$uq = $pdo->prepare($update_query);
				$uq->bindValue('RegionRecID', $RegionRecID);	
				$uq->bindValue('RegionName', $RegionName);
				$uq->execute();
				$Error = '';
			}
			
			if(!headers_sent())	
			{
				header("Location:RegionView.php");
			}
			else
			{
				echo "<script>window.location.href='RegionView.php';</script>";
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
	<li class="breadcrumb-item"><a href="../Region/RegionView.php">Region</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-map text-primary"></i><strong class="h5"> Region </strong>
				<div class="card-actions">
					<button onClick="window.location='../Region/RegionView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="RegionNewForm" method="post" action="RegionNew.php?Edit=<?php echo $Edit;?>&RegionRecID=<?php echo $RegionRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-6">
							
							
							<div class="form-group ">
								<label class="form-control-label" for="RegionName">Name <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="RegionName" name="RegionName" placeholder="Name" value="<?php echo $RegionName;?>"  onKeyPress="return checkAlphaNumeric();" required  oninvalid="toastr.error('Enter Name!','',{'closeButton':'true'});"  >
							</div>
							

							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="save" id="save" value="save" <?php if($Edit==2){?> disabled="disabled" <?php }?> ><i class="fa fa-check" ></i> Save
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