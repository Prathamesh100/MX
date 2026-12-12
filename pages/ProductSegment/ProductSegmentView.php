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



$SelectRTxt1	= "SELECT RecID,ProductSegment,ProductSelectionRequired FROM productsegment WHERE RecID!=-1";


$SelectRTxt1.=" ORDER BY ProductSegment";
$SelectRQry1	= $pdo->prepare($SelectRTxt1);
$SelectRQry1->execute();
$SelectRQry1DS1	= $SelectRQry1->fetchAll();


include('../../common/navigationbar.php');
?>

<script type="text/javascript">
</script>
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item">Product Segment</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-product-hunt text-primary"></i>
				<strong class="h5">Product Segment</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						
						&nbsp;&nbsp;
						<button type="button" class="btn btn-success btn-sm" name="newBtn" id="newBtn" onclick="location.href='ProductSegmentNew.php?ProductSegmentRecID=&Edit='"><i class="fa fa-plus"></i>&nbsp; New</button>
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onclick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				
				
					<form name="ProductSegmentPageTable" id="ProductSegmentPageTable" action="ProductSegmentView.php" method="post" class="form-horizontal" role="form">
					<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						

						<th width="50%" id="Viewth" style="text-align:left">Product Segment</th>
						<th width="30%" id="Viewth" style="text-align:left">Product Selection Required</th>
						<th id="Viewth" style="text-align:center">Action</th>
					</tr>
					</thead>
					
					<tbody>
					<?php
					
					$SrNo = 1;
					foreach($SelectRQry1DS1 as $row1)
					{
					$RecID				= $row1['RecID'];
					$VProductSegment		= $row1['ProductSegment'];
					$VProductSelectionRequired		= $row1['ProductSelectionRequired'];
					
					if($VProductSelectionRequired==1)
					{
					$VProductSelectionRequired='YES';
					}
					else
					{
					$VProductSelectionRequired='NO';
					}
					?>
					<tr>
						

						<td id="Viewtd" style="text-align:left"><?php echo $VProductSegment;?></td>
						<td id="Viewtd" style="text-align:left"><?php echo $VProductSelectionRequired;?></td>
						<td id="Viewtd" style="text-align:center">											
						<button type="button"  class="btn btn-outline-primary btn-sm" onclick="location.href='ProductSegmentNew.php?ProductSegmentRecID=<?php echo $RecID;?>&Edit=1'" title="Modify"><i class="fa fa-pencil " ></i></button>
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