<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($ProductGroupMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$Error = '';

$SelectPGTxt1	= "SELECT  * FROM product_group ORDER BY ProductGroup";
$SelectPGQry1	= $pdo->prepare($SelectPGTxt1);
$SelectPGQry1->execute();
$SelectPGQry1DS1	= $SelectPGQry1->fetchAll();


include('../../common/navigationbar.php');
?>
<script type="text/javascript">

</script>
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item">Product Group</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-package text-primary"></i>
					<strong class="h5"> Product Group</strong>
					
				<div class="float-right" style="padding-right:50px; vertical-align:middle; padding-top:3px;">	
						
					<button class="btn btn-success btn-sm" onclick="window.location='ProductGroupNew.php?Edit=&PGRecID='"  ><i class="fa fa-plus "></i>&nbsp; New</button>
							
				</div>
					<div class="card-actions">
						<button onclick="window.location='../Common/home.php'">
						<span class="text-muted"><i class="fa fa-close"></i></span>
						</a>
						</button>
					</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">
				<?php if($Error!=''){?><div class="alert alert-danger" style="margin-top:1%" ><?php echo $Error;?></div><?php }?>
				
					<form name="ProductGroupPageTable" action="ProductGroupView.php" method="post" class="form-horizontal" role="form">
					<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						
						<th width="80%" id="Viewth" style="text-align:left">Product Group</th>
						<th id="Viewth" style="text-align:center">Action</th>
					</tr>
					</thead>
					
					<tbody>
					<?php
					
					$SrNo = 1;
					foreach($SelectPGQry1DS1 as $row1)
					{
					$RecID				= $row1['RecID'];
					$VProductGroup		= $row1['ProductGroup'];
					?>
					<tr>
						
						<td id="Viewtd" style="text-align:left"><?php echo $VProductGroup;?></td>
						<td id="Viewtd" style="text-align:center">											
						<button type="button"  class="btn btn-outline-primary btn-sm" onclick="location.href='ProductGroupNew.php?PGRecID=<?php echo $RecID;?>&Edit=1'" title="Modify"><i class="fa fa-pencil " ></i></button>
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