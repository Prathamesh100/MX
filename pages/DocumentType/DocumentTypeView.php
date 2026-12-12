<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($DocumentTypeMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ErrorRetain = '';



$SelectDocTypeTxt1	= "SELECT RecID,DocumentType,SubTypeAppl FROM document_type WHERE RecID!=-1";


$SelectDocTypeTxt1.=" ORDER BY DocumentType";
$SelectDocTypeQry1	= $pdo->prepare($SelectDocTypeTxt1);
$SelectDocTypeQry1->execute();
$SelectDocTypeQry1DS1	= $SelectDocTypeQry1->fetchAll();


include('../../common/navigationbar.php');
?>

<script type="text/javascript">
</script>
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item">Document Type</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-duplicate text-primary"></i>
				<strong class="h5">Document Type</strong>
					
				
				
				
				<div class="card-actions">
					<button onclick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				
				
					<form name="DocumentTypePageTable" id="DocumentTypePageTable" action="DocumentTypeView.php" method="post" class="form-horizontal" role="form">
					<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						

						<th width="50%" id="Viewth" style="text-align:left">Document Type</th>
						<th width="30%" id="Viewth" style="text-align:left">Sub Type Applicable</th>
						<th id="Viewth" style="text-align:center">Action</th>
					</tr>
					</thead>
					
					<tbody>
					<?php
					
					$SrNo = 1;
					foreach($SelectDocTypeQry1DS1 as $row1)
					{
					$RecID				= $row1['RecID'];
					$VDocumentType		= $row1['DocumentType'];
					$VSubTypeAppl		= $row1['SubTypeAppl'];
					
					if($VSubTypeAppl==1)
					{
					$VSubTypeAppl='YES';
					}
					else
					{
					$VSubTypeAppl='NO';
					}
					?>
					<tr>
						

						<td id="Viewtd" style="text-align:left"><?php echo $VDocumentType;?></td>
						<td id="Viewtd" style="text-align:left"><?php echo $VSubTypeAppl;?></td>
						<td id="Viewtd" style="text-align:center">											
						<button type="button"  class="btn btn-outline-primary btn-sm" onclick="location.href='DocumentTypeNew.php?DocumentTypeRecID=<?php echo $RecID;?>&Edit=1'" title="Modify"><i class="fa fa-pencil " ></i></button>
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