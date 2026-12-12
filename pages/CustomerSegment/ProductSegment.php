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


if($Edit !='')
{
	$SelectCustomerSegmentQry	= $pdo->prepare("SELECT * FROM customer_segment WHERE RecID=:CustomerSegmentRecID");
	$SelectCustomerSegmentQry->bindValue('CustomerSegmentRecID',$CustomerSegmentRecID);
	$SelectCustomerSegmentQry->execute();
	$SelectCustomerSegmentQryDS	= $SelectCustomerSegmentQry->fetch();
	$CustomerSegment				= $SelectCustomerSegmentQryDS['CustomerSegment'];
}

if(isset($_POST['save']))
{
	//$CustomerSegment = trim($_POST['CustomerSegment']);
	
	 if(isset($_POST['ProductSegment']))
	 {
	 $ProductSegment = $_POST['ProductSegment'];
	 }
	$a=array();
		
			if($CustomerSegmentRecID=='')//Insert
			{
				
				$Error = '';
				
				if($ProductSegment !='')
				{
				foreach($_POST['ProductSegment'] as $selected) 

					 {
					  $ProductSegmentRecID = $selected;
						   if($ProductSegmentRecID!="")

						   {

							  array_push($a,$selected);
							  
							  
								$insert_child_query="INSERT INTO cust_seg_prod_seg_ch (CustomerSegmentRecID,ProductSegmentRecID) 																																VALUES(:CustomerSegmentRecID,:ProductSegmentRecID)";
								
								$icq = $pdo->prepare($insert_child_query);
								$icq->bindValue('CustomerSegmentRecID', $CustomerSegmentRecID);
								$icq->bindValue('ProductSegmentRecID', $ProductSegmentRecID);
								$icq->execute();
							}
						}
					}
							  
							  
			}
			else if($CustomerSegmentRecID!='')//Update
			{
				
				$Error = '';
				
				$ucq = $pdo->prepare("DELETE FROM cust_seg_prod_seg_ch 
									WHERE CustomerSegmentRecID=$CustomerSegmentRecID");		
								$ucq->execute();
								
				if($ProductSegment !='')
				{
				foreach($_POST['ProductSegment'] as $selected) 

					 {
					  $ProductSegmentRecID = $selected;
						   if($ProductSegmentRecID!="")

						   {

							  array_push($a,$selected);
							  

								$insert_child_query="INSERT INTO cust_seg_prod_seg_ch (CustomerSegmentRecID,ProductSegmentRecID) 																																VALUES(:CustomerSegmentRecID,:ProductSegmentRecID) ";
								
								$icq = $pdo->prepare($insert_child_query);
								$icq->bindValue('CustomerSegmentRecID', $CustomerSegmentRecID);
								$icq->bindValue('ProductSegmentRecID', $ProductSegmentRecID);
								$icq->execute();
							}
					}
					
				}		
					
			}
			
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
function ProductSegmentValidation(){
	var checked=false;
	
	var elements = document.getElementsByName("ProductSegment[]");
	for(var i=0; i < elements.length; i++){
		if(elements[i].checked) {
			checked = true;
		}
	}
	
		if (checked) {
			return true;
		}
		else
		{
		toastr.error("Select Atleast one Product Segment");
		return false;
		}
	
}


</script>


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
			
			
			<form id="CustomerSegmentNewForm" method="post" action="ProductSegment.php?Edit=<?php echo $Edit;?>&CustomerSegmentRecID=<?php echo $CustomerSegmentRecID; ?>" enctype="multipart/form-data">
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row">
					
					<div class="col-sm-4">
						<div class="callout callout-info">
							<small class="text-muted">Customer Segment</small>
							<br>
							<strong class="h5"><?php echo $CustomerSegment;?></strong>
							<div class="chart-wrapper">
								<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
							</div>
						</div>
					</div>
				</div>
				
				<div class="row">
						<div class="col-md-3">
							
							
						
							  <div class="form-group ">
								<label class="form-control-label" for="CustomerSegment">Product Segment <font style="color:#FF0000">*</font>&nbsp;</label><br/>
							<?php 
							
							$SelectProductSegment="SELECT cspsc.ProductSegmentRecID FROM cust_seg_prod_seg_ch cspsc
													LEFT JOIN customer_segment cs ON cs.RecID= cspsc.CustomerSegmentRecID
							 						WHERE CustomerSegmentRecID  ='$CustomerSegmentRecID' "; 
							$SelectProductSegment1Qry	= $pdo->prepare($SelectProductSegment);
							$SelectProductSegment1Qry->execute(); 
							$SelectProductSegment1QryDS	= $SelectProductSegment1Qry->fetchAll(PDO::FETCH_ASSOC);
							
							foreach($SelectProductSegment1QryDS as $row)
							{
							$Array1[] = $row['ProductSegmentRecID'];
							}
							
							$SelectProductSegmentTxt="SELECT RecID,ProductSegment FROM productsegment WHERE RecID!=-1 "; 
							$SelectProductSegmentQry	= $pdo->prepare($SelectProductSegmentTxt);
							$SelectProductSegmentQry->execute();
							$SelectProductSegmentQryDS	= $SelectProductSegmentQry->fetchAll();
							
							$i=1;
							foreach($SelectProductSegmentQryDS as $row1)
							{
							$ProductSegmentRecID		= $row1['RecID'];
							$ProductSegment				= $row1['ProductSegment'];


							?>
							
								<!--<label class="form-control-label" for="ProductSegment[]"></label>
								<div class="form-group checkbox checkbox-info checkbox-square" >
								<input type="checkbox" id="<?php //echo "ProductSegment".$i;?>" name="ProductSegment[]" value="<?php //echo $ProductSegmentRecID ?>"
								 <?php //foreach($Array1 as $key => $value){ if(($ProductSegmentRecID) ==$value &&( $Edit!='')){?>  checked="checked"<?php //}}?>  /><!-- -->
								<!--<label for="ProductSegment[]" ><?php //echo $ProductSegment ?></label>
								</div>	-->
								
							
							<label class="checkbox-inline">
							<input type="checkbox" class="checkbox-info"  name="ProductSegment[]" style="width:20px;height:20px;" id="<?php echo "ProductSegment".$i;?>" 
							value="<?php echo $ProductSegmentRecID;?>"      
						   <?php foreach($Array1 as $key => $value){ if(($ProductSegmentRecID) ==$value &&( $Edit!='')){?> checked="checked" <?php } }?> /> 
						   <span style=" vertical-align:super"><?php echo $ProductSegment;?></span>
							</label>
							<br/>
								
							<?php  	$i++;
							}?>
							</div>
							<div>&nbsp;</div>	
							
							<div class="form-group">
							<button type="button" class="btn btn-secondary" name="backbtn" id="backbtn" value="Back" onClick="location.href='CustomerSegmentNew.php?CustomerSegmentRecID=<?php echo $CustomerSegmentRecID ?>&Edit=<?php echo $Edit ?>'"> Back </button>&nbsp;&nbsp;
								<button type="submit" class="btn btn-primary" name="save" id="save" value="save" <?php if($Edit==2){?> disabled="disabled" <?php }?> onClick="return ProductSegmentValidation();" ><i class="fa fa-check" ></i> Save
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
