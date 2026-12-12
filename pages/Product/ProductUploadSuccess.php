<?php
include '../../common/global.php';
include '../../common/globalrights.php';

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($ProductMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$pdo = Database::connect();

$ErrorE = '';

include('../../common/navigationbar.php');
?>
<style>
.readonlyCell
{
	background-color:#F8F8F9;
}
</style>

<body style="min-width:500px;">
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item">Product </li>
	<li class="breadcrumb-item active">Upload</li>
</ol>       


<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card" style="min-height:610px;">
			<div class="card-header">
				<i class="glyphicons glyphicons-lab-alt text-primary"></i><strong class="h5">Product </strong>
				<div class="card-actions">
					<button onClick="window.location='../Common/home.php'">
						<span class="text-muted"><i class="fa fa-close"></i></span>
						</a>
					</button>
				</div>
			</div>
			
			<div class="card-block">
				<div class="row">
					<div class="col-md-12">
					<!--Form Starts-->
					<form id="ProductUploadForm" method="post" action="" enctype="multipart/form-data">
					<div class="alert alert-warning" style="text-align:center"><?php echo 'Records Successfully uploaded';?></div>
					

					<div class="form-group">
						<button type="button" class="btn btn-secondary" name="backbtn" id="backbtn" value="Back" onClick="location.href='ProductView.php'"> Back </button>
					</div>
					</form>
					<!--Form End-->
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php 
include('../../common/footer.php');
?>