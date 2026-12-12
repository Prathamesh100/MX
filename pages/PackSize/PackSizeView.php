<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
/*
if($RegionMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}
*/
$ErrorRetain = '';
$PackSize = '';


$SelectPSTxt1	= "SELECT p.RecID,PackSize,u.UnitOfMeasure,UnitSize FROM pack_size p
          		LEFT JOIN uom u ON u.RecID=p.UOMRecID
		         WHERE p.RecID!=-1";



if(isset($_POST['search']))
{

	$PackSize = trim($_POST['PackSize']);
	

	if($PackSize!='')
	{
		$SelectPSTxt1.=" AND PackSize LIKE '%$PackSize%' ";
	}
}

$SelectPSTxt1.=" ORDER BY PackSize";
$SelectPSQry1	= $pdo->prepare($SelectPSTxt1);
$SelectPSQry1->execute();
$SelectPSQry1DS1	= $SelectPSQry1->fetchAll();


include('../../common/navigationbar.php');
?>

<script type="text/javascript">
</script>
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item">Pack Size</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-cd text-primary"></i>
				<strong class="h5">Pack Size</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						<div class="input-group-btn">
							<div class="btn-group" role="group"> 
								<div class="dropdown dropdown-sm" id="Dropdowndiv" >
									<form name="PackSizePage" id="PackSizePage" action="PackSizeView.php" method="post" class="form-horizontal" role="form">
										<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
											<i class="fa fa-filter "></i>&nbsp; Filter
										</button>		
										<div class="dropdown-menu dropdown-menu-right" style="width:200px;">
											<div class="row">
												<div class="col-md-6" style="padding-left:40px;">

													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="PackSize"> Pack Size :</label>
													<input type="text" class="form-control form-control-sm" id="PackSize" name="PackSize" maxlength="50" placeholder="Name" style="width:160px;" value="<?php echo $PackSize;?>" onKeyPress="return checkAlphaNumeric();">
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
						<button type="button" class="btn btn-success btn-sm" name="newBtn" id="newBtn" onclick="location.href='PackSizeNew.php?PackSizeRecID=&Edit='"><i class="fa fa-plus"></i>&nbsp; New</button>
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onclick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				
				
					<form name="PackSizePageTable" id="PackSizePageTable" action="PackSizeView.php" method="post" class="form-horizontal" role="form">
					<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						

						<th width="20%" id="Viewth" style="text-align:left">PackSize</th>
						<th width="30%" id="Viewth" style="text-align:left">Unit Size</th>
						<th width="30%" id="Viewth" style="text-align:left">Unit of Measure</th>
						<th id="Viewth" style="text-align:center">Action</th>
					</tr>
					</thead>
					
					<tbody>
					<?php
					
					$SrNo = 1;
					foreach($SelectPSQry1DS1 as $row1)
					{
					$RecID				= $row1['RecID'];
					$VPackSize			= $row1['PackSize'];
					$vUnitOfMeasure		= $row1['UnitOfMeasure'];
					$vUnitSize 			= $row1['UnitSize'];
					?>
					<tr>
						

						<td id="Viewtd" style="text-align:left"><?php echo $VPackSize;?></td>
						<td id="Viewtd" style="text-align:left"><?php echo $vUnitSize;?></td>
						<td id="Viewtd" style="text-align:left"><?php echo $vUnitOfMeasure;?></td>
						<td id="Viewtd" style="text-align:center">											
						<button type="button"  class="btn btn-outline-primary btn-sm" onclick="location.href='PackSizeNew.php?PackSizeRecID=<?php echo $RecID;?>&Edit=1'" title="Modify"><i class="fa fa-pencil " ></i></button>
						</td>
					</tr>
					<?php
					$SrNo++;
					}
					?>
					</tbody>
					</table>
					</form>
				</div>
			</div>
		</div>
<?php 
include('../../common/footer.php');
?>
<style>
  th, td { white-space: nowrap !important;
  padding:0px; }
  
</style>
<script>
$(function(){
 $('.datatable').dataTable({
    "sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
    renderer: 'bootstrap',
    // "oLanguage": {
    //   "sLengthMenu": "_MENU_ records per page"
    // }
	
  });
 /* 
  $('.datatable').on( 'click', function () {
    //table.search( this.value ).draw();
	$('.datatable').dataTable().fnFilter('admin');

});*/
});
</script>