<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 			= '';
$Edit			= $_GET['Edit'];
$PackSizeRecID	= $_GET['PackSizeRecID'];

/*
if($RegionMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}
*/
$PackSize = $UnitSize='';
$valid=0;

$UOMRecID=-1;

if($Edit !='')
{
	$SelectPackSize	= $pdo->prepare("SELECT * FROM pack_size WHERE RecID=:PackSizeRecID");
	$SelectPackSize->bindValue('PackSizeRecID',$PackSizeRecID);
	$SelectPackSize->execute();
	$SelectPackSizeDS	= $SelectPackSize->fetch();
	$PackSize	= $SelectPackSizeDS['PackSize'];
	$UOMRecID	= $SelectPackSizeDS['UOMRecID'];
	$UnitSize	= $SelectPackSizeDS['UnitSize'];
	
}

if(isset($_POST['save']))
{
	$PackSize = trim($_POST['PackSize']);
	$UOMRecID = trim($_POST['UnitOfMeasure']);
	$UnitSize = trim($_POST['UnitSize']);
	
if($PackSize=='')
	{
		$Error = "Enter Pack Size";
		$valid=0;
	}
	else if($UnitSize=='')
	{
		$Error = "Enter Unit Size";
		$valid=0;
	}
	else if($UOMRecID==-1)
	{
		$Error = "Select Unit Of Measure";
		$valid=0;
	}
	
	else
	{
		//Check Product Group uniqueness
		if($PackSizeRecID=='')
		{
			$UniquenessCheck	= checkTDuplicate('pack_size','PackSize','UOMRecID','UnitSize',$PackSize,$UOMRecID,$UnitSize,'RecID',-1);
		}
		else
		{
			$UniquenessCheck	= checkTDuplicate('pack_size','PackSize','UOMRecID','UnitSize',$PackSize,$UOMRecID,$UnitSize,'RecID',$PackSizeRecID);
		}	
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "Pack Size already present";
			$valid=0;
		}
		else
		{
			if($PackSizeRecID=='')//Insert
			{
				$insert_query="INSERT INTO pack_size (PackSize,UOMRecID,UnitSize) VALUES(:PackSize,:UOMRecID,:UnitSize)";
				
				$iq = $pdo->prepare($insert_query);
				$iq->bindValue('PackSize', $PackSize);
				$iq->bindValue('UOMRecID', $UOMRecID);
				$iq->bindValue('UnitSize', $UnitSize);
				$iq->execute();
				$Error = '';
			}
			else if($PackSizeRecID!='')//Update
			{
			
				$update_query="UPDATE pack_size set PackSize=:PackSize,UOMRecID=:UOMRecID,UnitSize=:UnitSize WHERE RecID=:PackSizeRecID";
				$uq = $pdo->prepare($update_query);
				$uq->bindValue('PackSizeRecID', $PackSizeRecID);	
				$uq->bindValue('PackSize', $PackSize);
				$uq->bindValue('UOMRecID', $UOMRecID);
				$uq->bindValue('UnitSize', $UnitSize);
				$uq->execute();
				$Error = '';
			}
			
			if(!headers_sent())	
			{
				header("Location:PackSizeView.php");
			}
			else
			{
				echo "<script>window.location.href='PackSizeView.php';</script>";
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
	<li class="breadcrumb-item"><a href="../PackSize/PackSizeView.php">Pack Size</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-cd text-primary"></i><strong class="h5"> Pack Size </strong>
				<div class="card-actions">
					<button onClick="window.location='../PackSize/PackSizeView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="PackSizeNewForm" method="post" action="PackSizeNew.php?Edit=<?php echo $Edit;?>&PackSizeRecID=<?php echo $PackSizeRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-3">
							
							<div class="form-group ">
								<label class="form-control-label" for="PackSize">Pack Size <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="PackSize" name="PackSize" placeholder="Pack Size" value="<?php echo $PackSize;?>"  onKeyPress="return onlyNumbersDecimal();" required  oninvalid="toastr.error('Enter Pack Size!','',{'closeButton':'true'});"  >
							</div>
							
							<div class="form-group ">
								<label class="form-control-label" for="UnitSize">Unit Size <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="UnitSize" name="UnitSize" placeholder="Unit Size" value="<?php echo $UnitSize;?>"  onKeyPress="return onlyNumbersDecimal();" required  oninvalid="toastr.error('Enter Unit Size!','',{'closeButton':'true'});"  >
							</div>
							
							
							
							<div class="form-group ">
								<label class="form-control-label" for="UnitOfMeasure">Unit of Measure <font style="color:#FF0000">*</font></label>
								<select id="UnitOfMeasure" name="UnitOfMeasure" class="form-control">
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
													$UOM=$row['UnitOfMeasure'];
													
												?>			
												<option value="<?php echo $SUOMRecID;?>" <?php if($UOMRecID==$SUOMRecID) {?> selected="selected"<?php }?>><?php echo $UOM;?></option>
												<?php	
												}
												?>
											</select>
							</div>
							

							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="save" id="save" value="save" <?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="return PackSizeValidation();" ><i class="fa fa-check" ></i> Save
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
<script src="../../js/custom/PackSize.js"></script>