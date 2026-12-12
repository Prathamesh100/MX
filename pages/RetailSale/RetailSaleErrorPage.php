<?php
include '../../common/global.php';
include '../../common/globalrights.php';


if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
include('../../common/navigationbar.php');


$ErrorType = $_GET['ErrorType'];

?>
   <!-- Breadcrumb -->
   			<div class="container-fluid">
   			<?php
			if($ErrorType==1)
			{
			?>
			<div class="animated fadeIn">
			<br />
				<div class="alert alert-danger" style="text-align:center">Months not generated for next year</div>
			</div>
			<?php
			}
			 if($ErrorType==2)
			{
			?>
			<div class="animated fadeIn">
			<br />
				<div class="alert alert-danger" style="text-align:center">Cannot create record for next month</div>
			</div>
			<?php
			}
			 if($ErrorType==3)
			{
			?>
			<div class="animated fadeIn">
			<br />
				<div class="alert alert-danger" style="text-align:center">Cannot Generate new month</div>
			</div>
			<?php
			}
			?>
            
			<button type="button" class="btn btn-default" name="back" id="back" value="back" onclick="location.href='RetailSaleView.php'"> Back</button>
            </div>
<?php 
include('../../common/footer.php');
?>