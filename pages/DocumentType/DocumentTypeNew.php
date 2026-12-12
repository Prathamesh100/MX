<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 			= '';
$Edit			= $_GET['Edit'];
$DocumentTypeRecID	= $_GET['DocumentTypeRecID'];


if($DocumentTypeMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$DocumentType = '';
$SubTypeAppl=0;
$valid=0;


if($Edit !='')
{
	$SelectDocumentTypeQry	= $pdo->prepare("SELECT * FROM document_type WHERE RecID=:DocumentTypeRecID");
	$SelectDocumentTypeQry->bindValue('DocumentTypeRecID',$DocumentTypeRecID);
	$SelectDocumentTypeQry->execute();
	$SelectDocumentTypeQryDS	= $SelectDocumentTypeQry->fetch();
	$DocumentType				= $SelectDocumentTypeQryDS['DocumentType'];
	$SubTypeAppl				= $SelectDocumentTypeQryDS['SubTypeAppl'];
}

if(isset($_POST['save']))
{
	//$DocumentType = trim($_POST['DocumentType']);
	if(isset($_POST['SubTypeAppl']))
	{
	$SubTypeAppl=1;
	}
	else
	{
	$SubTypeAppl=0;
	}

		//Check Product Group uniqueness
	/*	if($RegionRecID!='')
		{
			$UniquenessCheck	= checkDuplicate('region','RegionCode',$RegionCode,'RecID',$RegionRecID);
		}	
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "Code already present";
			$valid=0;
		}
		else
		{*/
			if($DocumentTypeRecID!='')//Update
			{
				$update_query="UPDATE document_type set SubTypeAppl=:SubTypeAppl
								 WHERE RecID=:DocumentTypeRecID";
				$uq = $pdo->prepare($update_query);
				$uq->bindValue('DocumentTypeRecID', $DocumentTypeRecID);	
				$uq->bindValue('SubTypeAppl', $SubTypeAppl);
				$uq->execute();
				$Error = '';
			}
			
			if($SubTypeAppl==0 && $DocumentTypeRecID!='')
			{
				$DeleteRecord	= $pdo->prepare("DELETE FROM doc_sub_type WHERE DocumentTypeRecID=:DocumentTypeRecID");
				$DeleteRecord->bindValue('DocumentTypeRecID',$DocumentTypeRecID);
				$DeleteRecord->execute();
			}
			
			if(!headers_sent())	
			{
				header("Location:DocumentTypeView.php");
			}
			else
			{
				echo "<script>window.location.href='DocumentTypeView.php';</script>";
			}		
		//}
	
}



if(isset($_POST['next']))
{
	//$DocumentType = trim($_POST['DocumentType']);
	if(isset($_POST['SubTypeAppl']))
	{
	$SubTypeAppl=1;
	}
	else
	{
	$SubTypeAppl=0;
	}

		//Check Product Group uniqueness
	/*	if($RegionRecID!='')
		{
			$UniquenessCheck	= checkDuplicate('region','RegionCode',$RegionCode,'RecID',$RegionRecID);
		}	
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "Code already present";
			$valid=0;
		}
		else
		{*/
			if($DocumentTypeRecID!='')//Update
			{
				$update_query="UPDATE document_type set SubTypeAppl=:SubTypeAppl
								 WHERE RecID=:DocumentTypeRecID";
				$uq = $pdo->prepare($update_query);
				$uq->bindValue('DocumentTypeRecID', $DocumentTypeRecID);	
				$uq->bindValue('SubTypeAppl', $SubTypeAppl);
				$uq->execute();
				$Error = '';
			}
			
			if(!headers_sent())	
			{
				header("Location:DocumentSubType.php?DocumentTypeRecID=$DocumentTypeRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='DocumentSubType.php?DocumentTypeRecID=$DocumentTypeRecID&Edit=$Edit';</script>";
			}		
		//}
	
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
	<li class="breadcrumb-item"><a href="../DocumentType/DocumentTypeView.php">Document Type</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-duplicate text-primary"></i><strong class="h5"> Document Type </strong>
				<div class="card-actions">
					<button onClick="window.location='../DocumentType/DocumentTypeView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="DocumentTypeNewForm" method="post" action="DocumentTypeNew.php?Edit=<?php echo $Edit;?>&DocumentTypeRecID=<?php echo $DocumentTypeRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-3">
							
							
							<div class="form-group ">
								<label class="form-control-label" for="DocumentType">Document Type </label>
								<input type="text" class="form-control" id="DocumentType" name="DocumentType" placeholder="Document Type" 
								value="<?php echo $DocumentType;?>" readonly="readonly"  >
							</div>
							
						
							
							
									<label class="form-control-label" for="SubTypeAppl"></label>
									<div class="form-group checkbox checkbox-info checkbox-square" >
										<input  type="checkbox" id="SubTypeAppl" name="SubTypeAppl" tabindex="4" value="<?php $SubTypeAppl;?>" 
										 <?php if($SubTypeAppl==1){ ?> checked="checked" <?php }?>
										<?php if($Edit==2){?> onclick="return false" <?php }?>  /><!-- -->
										<label for="SubTypeAppl" >Sub Type Applicable</label>
										</div>	
									
							

							<div>&nbsp;</div>	
							
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="save" id="save" value="save" <?php if($Edit==2){?> disabled="disabled" <?php }?> ><i class="fa fa-check" ></i> Save
								</button>
								
								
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

<script>
$('#SubTypeAppl').on('click',function(){
	if(this.checked)
	{
		document.getElementById('save').style.display= "none";
		document.getElementById('next').style.display= "block";
	}
	else
	{
		document.getElementById('save').style.display= "block";
		document.getElementById('next').style.display= "none";
	}
});


$(document).ready(function() {

	if ($('#SubTypeAppl').is(':checked')) 
		{
			document.getElementById('save').style.display= "none";
			document.getElementById('next').style.display= "block";
		}
		else
		{
			document.getElementById('save').style.display= "block";
			document.getElementById('next').style.display= "none";
		}

});

</script>
<?php 
include('../../common/footer.php');
?>