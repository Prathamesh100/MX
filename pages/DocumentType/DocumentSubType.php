<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$DocumentTypeRecID	= $_GET['DocumentTypeRecID'];


if($DocumentTypeMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$SubType = '';
$CompanyRecID = 0;
$Array1[]='';
$valid=0;
$PSRecID=0;


	$SelectDocumentTypeQry	= $pdo->prepare("SELECT * FROM document_type WHERE RecID=:DocumentTypeRecID");
	$SelectDocumentTypeQry->bindValue('DocumentTypeRecID',$DocumentTypeRecID);
	$SelectDocumentTypeQry->execute();
	$SelectDocumentTypeQryDS	= $SelectDocumentTypeQry->fetch();
	$DocumentType				= $SelectDocumentTypeQryDS['DocumentType'];
	//$SubTypeAppl				= $SelectDocumentTypeQryDS['SubTypeAppl'];	
	
	
if(isset($_POST['save']))
{
	$CheckDocumentTypeCount = "SELECT count(*) as COUNT FROM doc_sub_type WHERE DocumentTypeRecID=:DocumentTypeRecID";
	$CheckDocumentTypeCountQry = $pdo->prepare($CheckDocumentTypeCount);
	$CheckDocumentTypeCountQry->bindValue('DocumentTypeRecID', $DocumentTypeRecID);
	$CheckDocumentTypeCountQry->execute();
	$CheckDocumentTypeCountQryDS	= $CheckDocumentTypeCountQry->fetchAll();
	foreach($CheckDocumentTypeCountQryDS as $row)
	{
		$DocumentTypeCount			= $row['COUNT'];
	}
	
	if($DocumentTypeCount<=0)
	{
	$Error="Enter atleast one Record";
	}
	else
	{
			if(!headers_sent())
			 { 
			   header("Location:DocumentTypeView.php");
			 }
			else
			 {
			  echo "<script>window.location.href='DocumentTypeView.php';</script>";
			 }		
	
	}

}

if(isset($_POST['Add']))
{
$SubType = $_POST['SubType'];

	if($SubType=='')
	{
	$Error = "Enter Sub Type";
	$valid=0;
	}
	else
	{
		
			$UniquenessCheck	= checkDouubleDuplicate('doc_sub_type','DocumentTypeRecID','SubType',$DocumentTypeRecID,$SubType,'DocumentTypeRecID',-1);
		
		
				if($UniquenessCheck==TRUE)
				{
					$Error = "Sub Type already present";
					$valid=0;
				}
				else
				{
		
						$insert_query="INSERT INTO doc_sub_type (DocumentTypeRecID,SubType) VALUES(:DocumentTypeRecID,:SubType)";
						
						$iq = $pdo->prepare($insert_query);
						$iq->bindValue('DocumentTypeRecID', $DocumentTypeRecID);
						$iq->bindValue('SubType', $SubType);
						$iq->execute();
				}
	}
}




if(isset($_POST['DocTypeDetails']))
{
	$DocTypeDetails	= $_POST['DocTypeDetails'];
	
	if($DocTypeDetails!='')
	{
		foreach($DocTypeDetails as $key=>$obj)
		{
			$updatedSubType = $obj['SubType'];
			
			if(isset($obj['deletebutton']))
			{
				//check if rights assigned				
				$DeleteRecord	= $pdo->prepare("DELETE FROM doc_sub_type WHERE RecID=:key");
				$DeleteRecord->bindValue('key',$key);
				$DeleteRecord->execute();
	
			}
			
			$UniquenessCheck	= checkDouubleDuplicate('doc_sub_type','DocumentTypeRecID','SubType',$DocumentTypeRecID,$updatedSubType,'RecID',$key);
			
			if($UniquenessCheck==TRUE)
			{
				$Error = "Sub Type already present";
				$valid=0;
			}
			else
			{
				if(isset($obj['savebutton']))
				{
					$UpdateRecord = $pdo->prepare("UPDATE doc_sub_type SET SubType=:updatedSubType WHERE RecID=:key ");
					$UpdateRecord->bindValue('updatedSubType',$updatedSubType);
					$UpdateRecord->bindValue('key',$key);
					$UpdateRecord->execute();
				}
			}
		}
	}
}




if(isset($_POST['Back']))
{
			
			if(!headers_sent())	
			{
				header("Location:DocumentTypeNew.php?DocumentTypeRecID=$DocumentTypeRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='DocumentTypeNew.php?DocumentTypeRecID=$DocumentTypeRecID&Edit=$Edit';</script>";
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
			
			
			<form id="DocumentSubTypeNewForm" method="post" action="DocumentSubType.php?Edit=<?php echo $Edit;?>&DocumentTypeRecID=<?php echo $DocumentTypeRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row" >
	<div class="col-sm-2">
		<div class="callout callout-info">
			<small class="text-muted">Document Type</small>
			<br>
			<strong class="h5"><?php echo $DocumentType;?></strong>
			<div class="chart-wrapper">
				<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
			</div>
		</div>
	</div>
	
				<br/>
			<div class="col-md-12" style="padding-left:2%;">
			
			
			<br/>
					
						<div class="col-md-12">
							<div class="form-group" align="center">
							<div style="width:50%;">
								<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
								<thead>
								<tr >
								<th>Sub Type</th>
								<th >Action</th>
								</tr>
								</thead>
								<tbody>
								<tr>
								<td align="center">
								<input type="text" class="form-control" id="SubType" name="SubType" placeholder="Document Sub Type" 
								 style="width:60%" ><font color="#FF0000">*</font></td>
								<td align="center">
								<button type="submit" class="btn btn-success" name="Add" id="Add" value="Add" 
								<?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="return DocumentSubTypevalidation();" >Add
								</button>
								</td>
								</tr>
								<?php 
								$SelectSubTypeDetails	= "SELECT RecID,SubType 
													   FROM doc_sub_type
													   WHERE DocumentTypeRecID=$DocumentTypeRecID";
								$SelectSubTypeDetailsQry = $pdo->prepare($SelectSubTypeDetails);
								$SelectSubTypeDetailsQry->execute();
								$SelectSubTypeDetailsQryDS	= $SelectSubTypeDetailsQry->fetchAll();
								$SrNo=1;
								foreach($SelectSubTypeDetailsQryDS as $row1)
								{
								$RecID				= $row1['RecID'];
								$vSubType			= $row1['SubType'];
								
								
								?>
								<tr>
									
			
									<td id="Viewtd" style="text-align:center" width="60%">
									<input type="text" class="form-control" id="<?php echo "SubTypeTxt".$SrNo ?>" 
									name="DocTypeDetails[<?php echo $RecID ?>][SubType]" placeholder="Document Sub Type" 
									value="<?php echo $vSubType;?>" style="display:none; width:60%" >
								
									<label style="color:#FF0000;display:none" id="<?php echo "SubTypeStar".$SrNo ?>" >*</label>
									<label style="width:90%; font-weight:200;"    id="<?php echo "SubTypeLbl".$SrNo?>"><?php echo $vSubType ?></label>
									</td>
									<td id="Viewtd" style="text-align:center">											
									
									
									<button type="submit"  name="DocTypeDetails[<?php echo $RecID ?>][savebutton]"  
									id="<?php echo "savebutton".$SrNo?>" 
									class="btn btn-outline-success btn-xs"  style="display:none;" onClick="return hideThisSubTypeDetailsSaveButton(<?php echo $SrNo ?>);" >
									<span class="fa fa-check"></span> 
									</button>
								
									<button type="button" name="DocTypeDetails[<?php echo $RecID ?>][cancelbutton]" 
									id="<?php echo "cancelbutton".$SrNo?>" 
									class="btn btn-outline-danger btn-xs"   style="display:none;" onClick="return CancelSubTypeDetailsEdit(<?php echo $SrNo ?>);"
									 data-toggle="tooltip" data-placement="top" title="Cancel" >
									<span class="fa fa-remove" ></span>
									</button>&nbsp;
								
									<button type="button" name="DocTypeDetails[<?php echo $RecID ?>][editbutton]" 
									id="<?php echo "editbutton".$SrNo?>"
									 class="btn btn-outline-primary" onClick="return editSubTypeDetailschk(<?php echo $SrNo ?>);"  data-toggle="tooltip" 
									data-placement="top" title="Edit">
									<i class="fa fa-pencil " ></i>
									</button>&nbsp;
									
							
									<button type="submit" name="DocTypeDetails[<?php echo $RecID ?>][deletebutton]" 
									id="<?php echo "deletebutton".$SrNo?>"
									 class="btn btn-outline-danger"  data-toggle="tooltip" 
									data-placement="top" title="Delete" >
									<i class="fa fa-trash " ></i>
									</button>&nbsp;
									
									</td>
								</tr>
								<?php
								$SrNo++;
										
								}
								?>
								</tbody>
								</table>
								</div>
							</div>
							

							<div>&nbsp;</div>	
							
							<div class="form-group" align="center">
							<button type="submit" class="btn btn-secondary" name="Back" id="Back" value="Back" >Back
								</button>
								&nbsp;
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
<script src="../../js/custom/DocumentType.js"></script>