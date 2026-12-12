<?php
include '../../common/global.php';
include '../../common/globalrights.php';
if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	

$error=-1;

if($NavDBBackup==0)
{
$user->redirect('../Common/ErrorPage.php');
}
include('../../common/navigationbar.php');
$pdo = Database::connect();
 try
 {
 $datet=date("d-m-y his");
 $BackupFileName='EVA12Mar2018_'.$datet.'.bak';
 $dbbackupQry="SqlCmd -E -S YTSSVR\SQLEXPRESS -Q \"BACKUP DATABASE OFI TO DISK='$BackupFileName' WITH INIT\"";
 $output =  exec($dbbackupQry);
  $error=0;
 }
 catch(exception $e)
 {
  $error=1;
 }
?>
   <!-- Breadcrumb -->
            
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item"><a href="#">Admin</a></li>
	<li class="breadcrumb-item active">Backup</li>
</ol>
            <div class="container-fluid">
                <div class="animated fadeIn">
				<?php if($error==0){ ?>
					<div class="alert alert-success">
					The backup of database completed successfully. Backup file name <?php echo $BackupFileName ?>
					</div>
				<?php }
				else
				{
				?>
					<div class="alert alert-danger">
					Something went wrong! Backup not created.
					</div>
				<?php } ?> 		
				</div>
			</div>
			
			


<?php 
include('../../common/footer.php');
?>
