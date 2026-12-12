<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($PriceListTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ErrorRetain = '';
$Active = 1;
				
$SelectRTxt1	= "SELECT RecID AS PLRecID,TrsYearRef,TrsNo,TrsDate,PriceListName,Post
						FROM price_list_header 
						WHERE RecID!=-1";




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
	<li class="breadcrumb-item">Price List</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-list-alt text-primary"></i>
				<strong class="h5">Price List</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
			
						<button type="button" class="btn btn-success btn-sm" name="newBtn" id="newBtn" onclick="location.href='PriceListNew.php?PriceListRecID=&Edit='"><i class="fa fa-plus"></i>&nbsp; New</button>
						&nbsp;&nbsp;
						
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onclick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				
				
					<form name="PriceListPageTable" id="PriceListPageTable" action="PriceListView.php" method="post" class="form-horizontal" role="form">
					<table class="table table-striped table-bordered table-hover datatable compact" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						
						<th width="15%" id="Viewth" style="text-align:left">Trs Date</th>
						<th width="15%" id="Viewth" style="text-align:left">Trs No</th>
						<th width="25%" id="Viewth" style="text-align:center">Price List Name</th>
						<th  width="10%" id="Viewth" style="text-align:center">Action</th>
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

<script type="text/javascript" src="../../js/custom/PriceList.js"></script>

<script>

</script>