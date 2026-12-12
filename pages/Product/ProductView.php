<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($ProductMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ErrorRetain = '';
$ProductGroupRecID = $ProductSegmentRecID = $ProductCode = $ProductName = '';
$Active = 1;

/*
$SelectRTxt1	= "SELECT p.RecID AS PRecID,ProductGroup,CompanyName,ProductCode,ProductName,Rate
						FROM product p
						LEFT JOIN product_group pg ON pg.RecID=p.ProductGroupRecID
						LEFT JOIN company c ON c.RecID=p.CompanyRecID
						WHERE p.RecID!=-1";
	*/					
$SelectRTxt1	= "SELECT ch.RecID AS PRecID,ProductCode,ProductName,ProductSegment,PackSize,Active
						FROM product_packsize_ch ch
						LEFT JOIN product p ON p.RecID=ch.ProductRecID
						LEFT JOIN productsegment ps ON ps.RecID=p.ProductSegmentRecID
						LEFT JOIN pack_size psz ON psz.RecID=ch.PackSizeRecID
						WHERE ch.RecID!=-1";



if(isset($_POST['search']))
{

	$ProductCode				= trim($_POST['ProductCode']);
	$ProductName				= trim($_POST['ProductName']);
	$ProductSegmentRecID 		= trim($_POST['ProductSegmentRecID']);
}


include('../../common/navigationbar.php');
?>
<style>
.resultstdright
{
	text-align:right; 
	vertical-align:middle;
	padding:0px;
}
.resultstdleft
{
	text-align:left; 
	vertical-align:middle;
	padding:0px;
}
.resultstdcenter
{
	text-align:center; 
	vertical-align:middle;
	padding: 0px;
}

.Viewtd
{
padding-bottom:2px;
padding-top:2px;
padding-right:4px;
padding-left:4px;
}

  th, td { white-space: nowrap !important;
  padding:0px; }
  
</style>
<link href="../../css/jquery.dataTables.min.css" rel="stylesheet">
<script type="text/javascript">
</script>
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item">Product</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-lab-alt text-primary"></i>
				<strong class="h5">Product</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						<div class="input-group-btn">
							<div class="btn-group" role="group"> 
								<div class="dropdown dropdown-sm" id="Dropdowndiv" >
									<form name="ProductPage" id="ProductPage" action="ProductView.php" method="post" class="form-horizontal" role="form">
										<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
											<i class="fa fa-filter "></i>&nbsp; Filter
										</button>		
										<div class="dropdown-menu dropdown-menu-right" style="width:200px;">
											<div class="row">
												<div class="col-md-6" style="padding-left:40px;">    
													
													
													
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="ProductCode"> Product Code :</label>
													<input type="text" class="form-control form-control-sm" id="ProductCode" name="ProductCode" maxlength="50" placeholder="Product Code" style="width:160px;" value="<?php echo $ProductCode;?>" onKeyPress="return NoSpecialCharValidation();">
													</div>
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="ProductName"> Product Name :</label>
													<input type="text" class="form-control form-control-sm" id="ProductName" name="ProductName" maxlength="200" placeholder="Product Name" style="width:160px;" value="<?php echo $ProductName;?>" onKeyPress="return NoSpecialCharValidation();">
													</div>
													
													
													
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="ProductSegmentRecID"> Product Segment :</label>
													<select class="form-control form-control-sm" name="ProductSegmentRecID" id="ProductSegmentRecID" style="width:160px;">
													<option value="">SELECT</option>
													<?php
													$SelectProductSegmentQry = $pdo->prepare("SELECT * FROM productsegment ORDER BY ProductSegment");
													$SelectProductSegmentQry->execute();
													$SelectProductSegmentQryDS = $SelectProductSegmentQry->fetchAll();
													foreach($SelectProductSegmentQryDS as $rrow)
													{
														$PSRecID		= $rrow['RecID'];
														$PSProductSegment	= $rrow['ProductSegment'];
													?>
													<option value="<?php echo $PSRecID;?>" <?php if($PSRecID==$ProductSegmentRecID){?> selected="selected"<?php }?>><?php echo $PSProductSegment;?></option>
													<?php
													}
													?>
													</select>
													</div>
													
											
													<div class="form-group">
														<button type="submit" class="btn btn-primary btn-sm" name="search" value="search"><i class="fa fa-search"></i>Search</button>
														&nbsp;&nbsp;
														<button type="submit" class="btn btn-outline-danger btn-sm"  id="resetbtn" name="resetbtn" value="resetbtn">
															<i class="fa fa-undo"></i> Reset
														</button>
													</div>
												</div>
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>
						&nbsp;&nbsp;
						<button type="button" class="btn btn-warning btn-sm" name="uploadBtn" id="uploadBtn" onclick="location.href='ProductUpload.php'">
						<i class="fa fa-upload"></i>&nbsp;Upload</button>
						&nbsp;&nbsp;
						<button type="button" class="btn btn-success btn-sm" name="newBtn" id="newBtn" onclick="location.href='ProductNew.php?ProductRecID=&Edit='"><i class="fa fa-plus"></i>&nbsp; New</button>
						&nbsp;&nbsp;
						
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onclick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				
				
					<form name="ProductPageTable" id="ProductPageTable" action="ProductView.php" method="post" class="form-horizontal" role="form">
					<table class="table table-striped table-bordered table-hover datatable compact" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						
						<th width="15%" id="Viewth" style="text-align:left">Product Code</th>
						<th width="15%" id="Viewth" style="text-align:left">Product Name</th>
						<th width="25%" id="Viewth" style="text-align:center">Pack Size</th>
						<th width="15%" id="Viewth" style="text-align:center">Product Segment</th>
						<th width="15%" id="Viewth" style="text-align:center">Active</th>
						<th id="Viewth" style="text-align:center">Action</th>
					</tr>
					</thead>
					
					<tbody>
					
					</tbody>
					</table>
					</form>
				</div>
			</div>
		</div>
<?php 
include('../../common/footer.php');
?>

<script type="text/javascript" src="../../js/custom/Product.js"></script>

<script>

</script>