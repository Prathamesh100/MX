<?php
include '../../common/global.php';
include '../../common/globalrights.php';


if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
include('../../common/navigationbar.php');
?>
   <!-- Breadcrumb -->
            

            <div class="container-fluid">
                <div class="animated fadeIn">
				<br />
					<div class="alert alert-danger" style="text-align:center">Access Denied</div>
				</div>
			</div>
<?php 
include('../../common/footer.php');
?>