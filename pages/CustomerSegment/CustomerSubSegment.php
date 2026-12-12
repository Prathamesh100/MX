<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$CustomerSegmentRecID	= $_GET['CustomerSegmentRecID'];


if($DocumentTypeMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}


$Array1[]='';
$valid=0;



	$SelectCustomerSegmentQry	= $pdo->prepare("SELECT * FROM customer_segment WHERE RecID=:CustomerSegmentRecID");
	$SelectCustomerSegmentQry->bindValue('CustomerSegmentRecID',$CustomerSegmentRecID);
	$SelectCustomerSegmentQry->execute();
	$SelectCustomerSegmentQryDS	= $SelectCustomerSegmentQry->fetch();
	$CustomerSegment				= $SelectCustomerSegmentQryDS['CustomerSegment'];

	
	
if(isset($_POST['save']))
{
	$CheckCustomerSegCount = "SELECT count(*) as COUNT FROM customer_sub_segment WHERE CustomerSegmentRecID=:CustomerSegmentRecID";
	$CheckCustomerSegCountQry = $pdo->prepare($CheckCustomerSegCount);
	$CheckCustomerSegCountQry->bindValue('CustomerSegmentRecID', $CustomerSegmentRecID);
	$CheckCustomerSegCountQry->execute();
	$CheckCustomerSegCountQryDS	= $CheckCustomerSegCountQry->fetchAll();
	foreach($CheckCustomerSegCountQryDS as $row)
	{
		$CustomerSegCount			= $row['COUNT'];
	}
	
	if($CustomerSegCount<=0)
	{
	$Error="Enter atleast one Record";
	}
	else
	{
			if(!headers_sent())
			 { 
			   header("Location:CustomerSegmentNew.php?CustomerSegmentRecID=$CustomerSegmentRecID&Edit=$Edit");
			 }
			else
			 {
			  echo "<script>window.location.href='CustomerSegmentNew.php?CustomerSegmentRecID=$CustomerSegmentRecID&Edit=$Edit';</script>";
			 }		
	
	}

}

if(isset($_POST['Add']))
{
$SubSegment = trim($_POST['SubSeg']);

	if($SubSegment=='')
	{
	$Error = "Enter Customer Sub Segment ";
	$valid=0;
	}
	else
	{
		
			$UniquenessCheck	= checkDouubleDuplicate('customer_sub_segment','CustomerSegmentRecID','CustomerSubSegmentName',$CustomerSegmentRecID,$SubSegment,'CustomerSegmentRecID',-1);
		
		
				if($UniquenessCheck==TRUE)
				{
					$Error = "Sub Type already present";
					$valid=0;
				}
				else
				{
		
						$insert_query="INSERT INTO customer_sub_segment (CustomerSegmentRecID,CustomerSubSegmentName) VALUES(:CustomerSegmentRecID,:SubSegment)";
						
						$iq = $pdo->prepare($insert_query);
						$iq->bindValue('CustomerSegmentRecID', $CustomerSegmentRecID);
						$iq->bindValue('SubSegment', $SubSegment);
						$iq->execute();
				}
	}
}




if(isset($_POST['SubSegmentDetails']))
{
	$SubSegmentDetails	= $_POST['SubSegmentDetails'];
	
	if($SubSegmentDetails!='')
	{
		foreach($SubSegmentDetails as $key=>$obj)
		{
			$updatedSubSegment = trim($obj['SubSegment']);
			
			if(isset($obj['deletebutton']))
			{
				//check if rights assigned				
				$DeleteRecord	= $pdo->prepare("DELETE FROM customer_sub_segment WHERE RecID=:key");
				$DeleteRecord->bindValue('key',$key);
				$DeleteRecord->execute();
	
			}
			
			$UniquenessCheck	= checkDouubleDuplicate('customer_sub_segment','CustomerSegmentRecID','CustomerSubSegmentName',$CustomerSegmentRecID,$updatedSubSegment,'RecID',$key);
			
			if($UniquenessCheck==TRUE)
			{
				$Error = "Sub Segment already present";
				$valid=0;
			}
			else
			{
				if(isset($obj['savebutton']))
				{
					if($updatedSubSegment!='')
					{
						$UpdateRecord = $pdo->prepare("UPDATE customer_sub_segment SET CustomerSubSegmentName=:updatedSubSegment WHERE RecID=:key ");
						$UpdateRecord->bindValue('updatedSubSegment',$updatedSubSegment);
						$UpdateRecord->bindValue('key',$key);
						$UpdateRecord->execute();
					}
					else
					{
						$Error = "Enter Customer Sub Segment ";
						$valid=0;
					}
				}
			}
		}
	}
}




if(isset($_POST['Back']))
{
			
			if(!headers_sent())	
			{
				header("Location:CustomerSegmentNew.php?CustomerSegmentRecID=$CustomerSegmentRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='CustomerSegmentNew.php?CustomerSegmentRecID=$CustomerSegmentRecID&Edit=$Edit';</script>";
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
	<li class="breadcrumb-item"><a href="../CustomerSegment/CustomerSegmentView.php">Customer Segment</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-copyright text-primary"></i><strong class="h5"> Customer Segment </strong>
				<div class="card-actions">
					<button onClick="window.location='../CustomerSegment/CustomerSegmentView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="DocumentSubTypeNewForm" method="post" action="CustomerSubSegment.php?Edit=<?php echo $Edit;?>&CustomerSegmentRecID=<?php echo $CustomerSegmentRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row" >
	<div class="col-sm-2">
		<div class="callout callout-info">
			<small class="text-muted">Customer Segment</small>
			<br>
			<strong class="h5"><?php echo $CustomerSegment;?></strong>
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
								<th>Sub Segment</th>
								<th >Action</th>
								</tr>
								</thead>
								<tbody>
								<tr>
								<td align="center">
								<input type="text" class="form-control" id="SubSeg" name="SubSeg" placeholder="Customer Sub Segment" 
								 style="width:60%;display:inline;" > <font color="#FF0000">*</font></td>
								<td align="center">
								<button type="submit" class="btn btn-success" name="Add" id="Add" value="Add" 
								<?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="return DocumentSubSegvalidation();" >Add
								</button>
								</td>
								</tr>
								<?php 
								$SelectSubsegmentDetails	= "SELECT RecID,CustomerSubSegmentName 
													   FROM customer_sub_segment
													   WHERE CustomerSegmentRecID=$CustomerSegmentRecID";
								$SelectSubsegmentDetailsQry = $pdo->prepare($SelectSubsegmentDetails);
								$SelectSubsegmentDetailsQry->execute();
								$SelectSubsegmentDetailsQryDS	= $SelectSubsegmentDetailsQry->fetchAll();
								$SrNo=1;
								foreach($SelectSubsegmentDetailsQryDS as $row1)
								{
								$RecID				= $row1['RecID'];
								$vSubSeg			= $row1['CustomerSubSegmentName'];
								
								
								/*$checkDocSubTypeChildQry	= $pdo->prepare("SELECT count(dih.DocumentSubTypeRecID) as SubTypeInDocIndexCount 
																		FROM document_index_header dih
																		LEFT JOIN doc_sub_type dst ON dst.RecID=dih.DocumentSubTypeRecID
																		 WHERE dst.RecID=:RecID");
								$checkDocSubTypeChildQry->bindValue('RecID',$RecID);
								$checkDocSubTypeChildQry->execute();
								$checkDocSubTypeChildQryDS	= $checkDocSubTypeChildQry->fetch();
								$SubTypeInDocIndexCount		= $checkDocSubTypeChildQryDS['SubTypeInDocIndexCount'];
								*/
								?>
								<tr>
									
			
									<td id="Viewtd" style="text-align:center" width="60%">
									<input type="text" class="form-control" id="<?php echo "SubSegTxt".$SrNo ?>" 
									name="SubSegmentDetails[<?php echo $RecID ?>][SubSegment]" placeholder="Customer Sub Segment" 
									value="<?php echo $vSubSeg;?>" style="display:none; width:60%" >
								
									<label style="color:#FF0000;display:none" id="<?php echo "SubSegStar".$SrNo ?>" >*</label>
									<label style="width:90%; font-weight:200;"    id="<?php echo "SubSegLbl".$SrNo?>"><?php echo $vSubSeg ?></label>
									</td>
									<td id="Viewtd" style="text-align:center">											
									
									
									<button type="submit"  name="SubSegmentDetails[<?php echo $RecID ?>][savebutton]"  
									id="<?php echo "savebutton".$SrNo?>" 
									class="btn btn-outline-success btn-xs"  style="display:none;" onClick="return hideThisSubSegDetailsSaveButton(<?php echo $SrNo ?>);" >
									<span class="fa fa-check"></span> 
									</button>
								
									<button type="button" name="SubSegmentDetails[<?php echo $RecID ?>][cancelbutton]" 
									id="<?php echo "cancelbutton".$SrNo?>" 
									class="btn btn-outline-danger btn-xs"   style="display:none;" onClick="return CancelSubSegDetailsEdit(<?php echo $SrNo ?>);"
									 data-toggle="tooltip" data-placement="top" title="Cancel" >
									<span class="fa fa-remove" ></span>
									</button>&nbsp;
								
									<button type="button" name="SubSegmentDetails[<?php echo $RecID ?>][editbutton]" 
									id="<?php echo "editbutton".$SrNo?>"
									 class="btn btn-outline-primary" onClick="return editSubSegDetailschk(<?php echo $SrNo ?>);"  data-toggle="tooltip" 
									data-placement="top" title="Edit" >
									<i class="fa fa-pencil " ></i>
									</button>&nbsp;
									
							
									<button type="submit" name="SubSegmentDetails[<?php echo $RecID ?>][deletebutton]" 
									id="<?php echo "deletebutton".$SrNo?>"
									 class="btn btn-outline-danger"  data-toggle="tooltip" 
									data-placement="top" title="Delete"   >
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
<script src="../../js/custom/CustomerSegment.js"></script>