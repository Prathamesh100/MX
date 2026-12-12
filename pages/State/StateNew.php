<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 			= '';
$Edit			= $_GET['Edit'];
$StateRecID	= $_GET['StateRecID'];


if($StateMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$StateName = '';
$valid=0;


if($Edit !='')
{
	$SelectState	= $pdo->prepare("SELECT * FROM state WHERE RecID=:StateRecID");
	$SelectState->bindValue('StateRecID',$StateRecID);
	$SelectState->execute();
	$SelectStateDS	= $SelectState->fetch();
	$StateName		= $SelectStateDS['StateName'];
	
}

if(isset($_POST['next']))
{
	$StateName 	= trim($_POST['StateName']);
	

if($StateName=='')
	{
		$Error = "Enter State";
		$valid=0;
	}
	else
	{
		//Check  uniqueness
		if($StateRecID=='')
		{
			$UniquenessCheck	= checkDuplicate('state','StateName',$StateName,'RecID',-1);
		}
		else
		{
			$UniquenessCheck	= checkDuplicate('state','STateName',$StateName,'RecID',$StateRecID);
		}	
		if($UniquenessCheck==TRUE)
		{
			$Error = "State already present";
			$valid=0;
		}
		else
		{
			if($StateRecID=='')//Insert
			{
				$insert_query="INSERT INTO state(StateName) VALUES(:StateName)";
				
				$iq = $pdo->prepare($insert_query);
				$iq->bindValue('StateName', $StateName);
				$iq->execute();
				$StateRecID = $pdo->lastInsertId();
				$Error = '';
			}
			else if($StateRecID!='')//Update
			{
				
				$update_query="UPDATE state set StateName=:StateName WHERE RecID=:StateRecID";
				$uq = $pdo->prepare($update_query);
				$uq->bindValue('StateRecID', $StateRecID);	
				$uq->bindValue('StateName', $StateName);
				$uq->execute();
				$Error = '';
			}
			
			if(!headers_sent())	
			{
			if($Edit==''){$Edit=1;}
				header("Location:StateDistrictNew.php?StateRecID=$StateRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='StateDistrictNew.php?StateRecID=$StateRecID&Edit=$Edit';</script>";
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
	<li class="breadcrumb-item"><a href="../State/StateView.php">State</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-thumb-tack text-primary"></i><strong class="h5"> State </strong>
				<div class="card-actions">
					<button onClick="window.location='../State/StateView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="StateNewForm" method="post" action="StateNew.php?Edit=<?php echo $Edit;?>&StateRecID=<?php echo $StateRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-6">
							
							
							<div class="form-group ">
								<label class="form-control-label" for="StateName">State <font style="color:#FF0000">*</font></label>
								<input type="text" class="form-control" id="StateName" name="StateName" placeholder="State" value="<?php echo $StateName;?>"  onKeyPress="return checkAlphaNumeric();" required  oninvalid="toastr.error('Enter State!','',{'closeButton':'true'});"  >
							</div>
							

							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="next" id="next" value="next" <?php if($Edit==2){?> disabled="disabled" <?php }?> ><i class="fa fa-check" ></i> Next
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