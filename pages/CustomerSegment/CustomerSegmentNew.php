<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 			= '';
$Edit			= $_GET['Edit'];
$CustomerSegmentRecID	= $_GET['CustomerSegmentRecID'];

/*
if($RegionMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}
*/
$CustomerSegment = '';
$Array1[]='';

$valid=0;
$CheckCustomerSegCount = "SELECT count(*) as COUNT FROM customer_sub_segment WHERE CustomerSegmentRecID=:CustomerSegmentRecID";
	$CheckCustomerSegCountQry = $pdo->prepare($CheckCustomerSegCount);
	$CheckCustomerSegCountQry->bindValue('CustomerSegmentRecID', $CustomerSegmentRecID);
	$CheckCustomerSegCountQry->execute();
	$CheckCustomerSegCountQryDS	= $CheckCustomerSegCountQry->fetchAll();
	foreach($CheckCustomerSegCountQryDS as $row)
	{
		$CustomerSubSegCount			= $row['COUNT'];
	}
	
	
	$CheckProdSegCount = "SELECT count(*) as PSCOUNT FROM cust_seg_prod_seg_ch WHERE CustomerSegmentRecID=:CustomerSegmentRecID";
	$CheckProdSegCountQry = $pdo->prepare($CheckProdSegCount);
	$CheckProdSegCountQry->bindValue('CustomerSegmentRecID', $CustomerSegmentRecID);
	$CheckProdSegCountQry->execute();
	$CheckProdSegCountQryDS	= $CheckProdSegCountQry->fetchAll();
	foreach($CheckProdSegCountQryDS as $prodseg)
	{
		$ProductSegCount			= $prodseg['PSCOUNT'];
	}

if($Edit !='')
{
	$SelectCustomerSegmentQry	= $pdo->prepare("SELECT * FROM customer_segment WHERE RecID=:CustomerSegmentRecID");
	$SelectCustomerSegmentQry->bindValue('CustomerSegmentRecID',$CustomerSegmentRecID);
	$SelectCustomerSegmentQry->execute();
	$SelectCustomerSegmentQryDS	= $SelectCustomerSegmentQry->fetch();
	$CustomerSegment				= $SelectCustomerSegmentQryDS['CustomerSegment'];
	
	
}

if((isset($_POST['ProductSegment'])) || (isset($_POST['CustomerSubSegment'])))
{
	$CustomerSegment = trim($_POST['CustomerSegment']);
	
	
	 if($CustomerSegment=='')
	{
		$Error = "Enter Customer Segment";
		$valid=0;
	}
	else
	{
		//Check Customer Segment uniqueness
		if($CustomerSegmentRecID=='')
		{
			$UniquenessCheck	= checkDuplicate('customer_segment','CustomerSegment',$CustomerSegment,'RecID',-1);
		}
		else
		{
			$UniquenessCheck	= checkDuplicate('customer_segment','CustomerSegment',$CustomerSegment,'RecID',$CustomerSegmentRecID);
		}	
		
		if($UniquenessCheck==TRUE)
		{
			$Error = "Customer Segment already present";
			$valid=0;
		}
		else
		{
			if($CustomerSegmentRecID=='')//Insert
			{
				$insert_query="INSERT INTO customer_segment (CustomerSegment) VALUES(:CustomerSegment)";
				
				$iq = $pdo->prepare($insert_query);
				$iq->bindValue('CustomerSegment', $CustomerSegment);
				$iq->execute();
				$CustomerSegmentRecID=$pdo->lastInsertId();
				$Error = '';
				
				
							  
							  
			}
			else if($CustomerSegmentRecID!='')//Update
			{
				$update_query="UPDATE customer_segment set CustomerSegment=:CustomerSegment
								 WHERE RecID=:CustomerSegmentRecID";
				$uq = $pdo->prepare($update_query);
				$uq->bindValue('CustomerSegmentRecID', $CustomerSegmentRecID);	
				$uq->bindValue('CustomerSegment', $CustomerSegment);
				$uq->execute();
				$Error = '';
				
				
			}
			if($Edit==''){ $Edit=1; }
			if(isset($_POST['ProductSegment']))
			{
				if(!headers_sent())	
				{		
						header("Location:ProductSegment.php?CustomerSegmentRecID=$CustomerSegmentRecID&Edit=$Edit");
				}
				else
				{
						echo "<script>window.location.href='ProductSegment.php?CustomerSegmentRecID=$CustomerSegmentRecID&Edit=$Edit';</script>";

				}	
			}
			
			if(isset($_POST['CustomerSubSegment']))
			{
			
				if(!headers_sent())	
				{	
						header("Location:CustomerSubSegment.php?CustomerSegmentRecID=$CustomerSegmentRecID&Edit=$Edit");
				}
				else
				{	
						echo "<script>window.location.href='CustomerSubSegment.php?CustomerSegmentRecID=$CustomerSegmentRecID&Edit=$Edit';</script>";	
				}	
			}
			
				
		}
	}		
}

include('../../common/navigationbar.php');
?>

<script type="text/javascript">
function CustomerSegmentValidation(){
	var checked=false;
	var CustomerSegment = document.getElementById('CustomerSegment');
	
	if(CustomerSegment.value!='')
	{
		return true;	
	}
	else
	{
	toastr.error("Enter customer Segment");
	CustomerSegment.focus();
	return false;
	}
}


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

<style>
.checkbox-info:checked{
  background-color: #5bc0de;
  border-color: #5bc0de; }

</style>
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
			
			
			<form id="CustomerSegmentNewForm" method="post" action="CustomerSegmentNew.php?Edit=<?php echo $Edit;?>&CustomerSegmentRecID=<?php echo $CustomerSegmentRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
						<div class="col-md-3">
							
							
						  <div class="form-group ">
								<label class="form-control-label" for="CustomerSegment">Customer Segment <font style="color:#FF0000">*</font></label>
							    <input type="text" class="form-control" id="CustomerSegment" name="CustomerSegment" placeholder="Customer segment" 
								value="<?php echo $CustomerSegment ?>"  required  
								oninvalid="toastr.error('Enter Customer Segment!','',{'closeButton':'true'});"  >
						  </div>
						</div>
					</div>
					
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<button type="submit" class="btn btn-primary" name="ProductSegment" id="ProductSegment" value="save" <?php if($Edit==2){?> disabled="disabled" <?php }?>  onClick="return CustomerSegmentValidation();" > Product Segment
								</button>&nbsp;&nbsp;
								
								<button type="submit" class="btn btn-primary" name="CustomerSubSegment" id="CustomerSubSegment" value="CustomerSubSegment" <?php if($Edit==2){?> disabled="disabled" <?php }?>  onClick="return CustomerSegmentValidation();" > Customer Sub Segment
								</button>
								&nbsp;&nbsp;
							<?php if($ProductSegCount>0)
							{?>
								<button type="button" class="btn btn-primary" name="save" id="save" value="save"  onClick="location.href='CustomerSegmentView.php'" ><i class="fa fa-check" ></i> Save
								</button>
							<?php }?>
							</div>
							
							
							<div>&nbsp;</div>	
							
						<div class="form-group">
								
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