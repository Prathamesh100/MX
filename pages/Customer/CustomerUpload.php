<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$LoggedInUser=$_SESSION['session_userid_MXRS'];

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($CustomerMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$pdo = Database::connect();

$ErrorE = '';

ini_set('max_execution_time', 900);

if(isset($_POST['sampledwnldbtn']))
{
	header("Location:CustomerSampleDownload.php");
}

if(isset($_POST['uploadbtn']))
{
	$current_date=date("Y-m-d");
	$current_time=date("His");
	
	if($_FILES['fileupload']['name']!="")
	{		
		$Vtarget=basename($_FILES['fileupload']['name']);
		$VfilenameArray=explode(".",$Vtarget);
		$Vextension=$VfilenameArray[1];
		if(($Vextension=='csv') || ($Vextension=='CSV'))
		{
			$VFileSize	= $_FILES['fileupload']['size'];
			
			if($VFileSize<2097152)
			{
				//basic file validations working.Temporarily Save the file in UPLOADS/ folder and later delete.
				$TMPtemp=$_FILES['fileupload']['tmp_name'];
				$TMPdir="../../UPLOADS/Customer/UPLOAD_FILES";
				$NextPageUpload = "UPLOADS/Customer/UPLOAD_FILES";
				$TMPtarget=basename($_FILES['fileupload']['name']);
				$TMPfilenameArray=explode(".",$TMPtarget);
				$TMPname=$TMPfilenameArray[0];
				$TMPextension=$TMPfilenameArray[1];
				$TMPpath=move_uploaded_file($_FILES['fileupload']['tmp_name'],$TMPdir."/Customer".$current_date."_".$current_time.".".$TMPextension);
				$TMPFilePath=$TMPdir."/Customer".$current_date."_".$current_time.".".$TMPextension;
				$NextPgUpPath=$NextPageUpload."/Customer".$current_date."_".$current_time.".".$TMPextension;
				include("../../pages/Customer/CustomerUploadValidation.php");
			}
			else
			{
				$ErrorE='File Size Should be Less Than 2MB!';
			}
		}
		else
		{
			$ErrorE='Selected File Should be csv file!';
		}		
	}
	else
	{
		$ErrorE='Select File!';
	}
}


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
	<li class="breadcrumb-item"><a href="../Customer/CustomerView.php">Customer</a> </li>
	<li class="breadcrumb-item active">Upload</li>
</ol>       


<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card" style="min-height:610px;">
			<div class="card-header">
				<i class="glyphicons glyphicons-user"></i><strong class="h5">Customer</strong>
				<div class="card-actions">
					<button onClick="window.location='../Customer/CustomerView.php'">
						<span class="text-muted"><i class="fa fa-close"></i></span>
						</a>
					</button>
				</div>
			</div>
			
			<div class="card-block">
				<div class="row">
					<div class="col-md-9">
					<!--Form Starts-->
					<form id="DistributorUploadForm" method="post" action="" enctype="multipart/form-data">
					<?php if($ErrorE!=''){?><div class="alert alert-danger"><?php echo $ErrorE;?></div><?php }?>
					
					
					<div class="form-group">
						<label class="form-control-label" for="Customer">Customer <font style="color:#FF0000">*</font></label>
					</div>
					
					<div class="form-group">
					
						<div class="input-groupCustom text-left">
							<div class="input-group" style="border:0px solid #000000; padding-left:0%">
								<span class="input-group-btn">
									<span class=" btn btn-primary btn-file">
										Select &hellip; &nbsp; <input type="file" id="fileupload" name="fileupload">
									</span>
								</span>
								<input type="text" id="fileuploadTXT" name="fileuploadTXT" class="form-control col-sm-12" placeholder="Customer" value="" readonly style="background:#EEEEEE;width:350px" >&nbsp;
							</div>
						</div>
					</div>
					

					
					<div class="form-group">
						<button type="submit" class="btn btn-primary" name="uploadbtn" id="uploadbtn" value="upload" onClick="return UploadFile();"  ><i class="fa fa-upload"></i> Upload</button>
						&nbsp;&nbsp;
						<button type="submit" class="btn btn-success" name="sampledwnldbtn" id="sampledwnldbtn" value="sampledwnldbtn" ><i class="fa fa-download"></i> Sample Download</button>
					</div>
					</form>
					<!--Form End-->
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script>
function UploadFile()
{
	var fileupload = document.getElementById('DistributorUploadForm').fileupload.value;
	
	if(fileupload!='')
	{
		return true;
	}
	else
	{
		toastr.error('Select File!','',{'closeButton':'true'});
		return false;
	}
}
</script>
<?php 
include('../../common/footer.php');
?>