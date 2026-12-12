<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 		= '';
$Edit		= $_GET['Edit'];
$UOMRecID	= $_GET['UOMRecID'];

/*
if($UOMMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}
*/

$UnitOfMeasure =$Abbrevation= '';
$valid=0;


if($Edit !='')
{
	$SelectUOM	= $pdo->prepare("SELECT * FROM uom WHERE RecID=:UOMRecID");
	$SelectUOM->bindValue('UOMRecID',$UOMRecID);
	$SelectUOM->execute();
	$SelectUOMDS	= $SelectUOM->fetch();
	$UnitOfMeasure	= $SelectUOMDS['UnitOfMeasure'];
	$Abbrevation	= $SelectUOMDS['Abbrevation'];
}

if(isset($_POST['save']))
{
	$UnitOfMeasure = trim($_POST['UnitOfMeasure']);
	
	$Abbrevation   = trim($_POST['Abbrevation']);
	

	
	 if($UnitOfMeasure=='')
	{
		$Error = "Enter Unit Of Measure";
		$valid=0;
	}
	else if($Abbrevation=='')
	{
		$Error = "Enter Abbrevation";
		$valid=0;
	}
	else
	{
		//Check Product Group uniqueness
	if($UOMRecID=='')
		{
			$UniquenessCheck	= checkDuplicate('uom','UnitOfMeasure',$UnitOfMeasure,'RecID',-1);
		}
		else
		{
			$UniquenessCheck	= checkDuplicate('uom','UnitOfMeasure',$UnitOfMeasure,'RecID',$UOMRecID);
		}	
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "Unit Of Measure already present";
			$valid=0;
		}
		else
		{
			if($UOMRecID=='')//Insert
			{
				$insert_query="INSERT INTO uom (UnitOfMeasure,Abbrevation) VALUES(:UnitOfMeasure,:Abbrevation)";
				
				$iq = $pdo->prepare($insert_query);
				$iq->bindValue('UnitOfMeasure', $UnitOfMeasure);
				$iq->bindValue('Abbrevation', $Abbrevation);
				$iq->execute();
				$Error = '';
			}
			else if($UOMRecID!='')//Update
			{
				$update_query="UPDATE uom set UnitOfMeasure=:UnitOfMeasure,Abbrevation=:Abbrevation WHERE RecID=:UOMRecID";
				$uq = $pdo->prepare($update_query);
				$uq->bindValue('UnitOfMeasure', $UnitOfMeasure);	
				$uq->bindValue('Abbrevation', $Abbrevation);
				$uq->bindValue('UOMRecID', $UOMRecID);
				$uq->execute();
				$Error = '';
			}
			
			if(!headers_sent())	
			{
				header("Location:UOMView.php");
			}
			else
			{
				echo "<script>window.location.href='UOMView.php';</script>";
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
	<li class="breadcrumb-item"><a href="../UOM/UOMView.php">Unit Of Measure</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-balance-scale text-primary"></i><strong class="h5"> Unit Of Measure </strong>
				<div class="card-actions">
					<button onClick="window.location='../UOM/UOMView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="UOMNewForm" method="post" action="UOMNew.php?Edit=<?php echo $Edit;?>&UOMRecID=<?php echo $UOMRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-6">
							
							
							<div class="form-group ">
								<label class="form-control-label" for="UnitOfMeasure">Unit Of Measure <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="UnitOfMeasure" name="UnitOfMeasure" placeholder="Unit Of Measure" value="<?php echo $UnitOfMeasure;?>"  onKeyPress="return onlyAlphabets();" required  oninvalid="toastr.error('Enter Unit Of Measure!','',{'closeButton':'true'});"  >
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="Abbrevation">Abbrevation <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="Abbrevation" name="Abbrevation" placeholder="Abbrevation" value="<?php echo $Abbrevation;?>"  onKeyPress="return onlyAlphabets();" required  oninvalid="toastr.error('Enter Abbrevation!','',{'closeButton':'true'});"  >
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