<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($UserRoleMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$Error = '';

if(isset($_POST['UserRole']))
{
	$UserRole	= $_POST['UserRole'];
	
	if($UserRole!='')
	{
		foreach($UserRole as $key=>$obj)
		{
			if(isset($obj['deletebutton']))
			{
										
					//Check if User Role is assigned to any user
					$CheckRefIntegrityValue	= CheckRefIntegrity('employee','UserRoleRecID',$key);
					
					if($CheckRefIntegrityValue==TRUE)
					{
						$Error = 'Cannot delete this User Role';
					}
					else
					{				
						$DeleteRecord	= $pdo->prepare("DELETE FROM user_role WHERE RecID=:key");
						$DeleteRecord->bindValue('key',$key);
						$DeleteRecord->execute();
					}
			}
		}
	}
}

$SelectUserRoleTxt	= "SELECT * FROM user_role WHERE RecID!=-1 ORDER BY UserRole";
$SelectUserRoleQry	= $pdo->prepare($SelectUserRoleTxt);
$SelectUserRoleQry->execute();
$SelectUserRoleQryDS	= $SelectUserRoleQry->fetchAll();

include('../../common/navigationbar.php');
?>
<script type="text/javascript">

</script>
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Admin</li>
	<li class="breadcrumb-item">User Role</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="icon-people text-success"></i>
					<strong class="h5"> User Role</strong>
					
					<div class="float-right" style="padding-right:50px; vertical-align:middle; padding-top:3px;">
							
					<button class="btn btn-success btn-sm" onclick="window.location='../UserRole/UserRoleNew.php?UserRoleRecID=&Edit='"><i class="fa fa-plus"></i>&nbsp; New</button>
					
					</div>
				
					
					<div class="card-actions">
						<button onclick="window.location='../Common/home.php'">
						<span class="text-muted"><i class="fa fa-close"></i></span>
						</a>
						</button>
					</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">
				<?php if($Error!=''){?><div class="alert alert-danger" style="margin-top:1%"><?php echo $Error;?></div><?php }?>
				<div class="row">
					<div class="col-md-6" align="left">
						
					</div>
					</div>
					
					<form name="UserRolePageTable" action="UserRoleView.php" method="post" class="form-horizontal" role="form">
					<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						
						<th width="75%" id="Viewth" style="text-align:left">User Role</th>
						<th width="15%" id="Viewth" style="text-align:center">Actions</th>
					</tr>
					</thead>
					
					<tbody>
					<?php
					$SrNo = 1;
					foreach($SelectUserRoleQryDS as $row)
					{
					$userroleid		= $row['RecID'];
					$LUserRole		= $row['UserRole'];
					?>
					<tr>
						
						<td id="Viewtd" style="text-align:left"><?php echo $LUserRole;?></td>
						<td id="Viewtd" style="text-align:center">						
						<button type="button" class="btn btn-outline-primary btn-sm" onclick="location.href='UserRoleNew.php?UserRoleRecID=<?php echo $userroleid;?>&Edit=1'" title="Modify"><i class="fa fa-pencil " ></i></button>
						
						<button type="submit" class="btn btn-outline-danger btn-sm" name="UserRole[<?php echo $userroleid;?>][deletebutton]" onclick="return ConfirmBoxMsg();" title="Delete"><i class="fa fa-trash-o " ></i></button>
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
});
</script>