<?php
include '../../common/global.php';
include '../../common/globalrights.php';

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($PrimarySaleTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$pdo = Database::connect();

$ErrorE = '';

ini_set('max_execution_time', 900);

$LoggedInUser=$_SESSION['session_userid_MXRS'];

if(isset($_POST['deletebtn']))
{
	
	$MonthRecID = $_POST['Month'];
	
	if($MonthRecID!=-1)
	{
	$current_date=date("Y-m-d");
	$current_time=date("His");
	       $RecordCount=0;
	    $CheckRetailSaleEntered = $pdo->prepare("SELECT COUNT(*) AS RecordCount FROM retail_sale_header
										WHERE FinYearMonthRecID=:MonthRecID ");
        $CheckRetailSaleEntered->bindValue('MonthRecID',$MonthRecID); 
        $CheckRetailSaleEntered->execute();
        $CheckRetailSaleEnteredDS 	= $CheckRetailSaleEntered->fetch();
        $RecordCount 				= $CheckRetailSaleEnteredDS['RecordCount'];
        
        if($RecordCount==0)
        {
            $DeletePrimarySaleForSelectedMonth = $pdo->prepare("DELETE FROM primarysale where MonthRecID=:MonthRecID ");
            $DeletePrimarySaleForSelectedMonth->bindValue('MonthRecID',$MonthRecID);
            $DeletePrimarySaleForSelectedMonth->execute();
            
        }
        else
        {
            $ErrorE='Cannot delete Primary Sale for Selected month. Invoice Already used in Retail Sale.!';
        }
	}
	else
	{
	$ErrorE='Select Month!';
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
	<li class="breadcrumb-item">Transaction</li>
	<li class="breadcrumb-item"><a href="../PrimarySale/PrimarySaleView.php">Primary Sale</a> </li>
	<li class="breadcrumb-item active">Delete</li>
</ol>       


<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card" style="min-height:610px;">
			<div class="card-header">
				<i class="glyphicons glyphicons-charts"></i><strong class="h5">Primary Sale</strong>
				<div class="card-actions">
					<button onClick="window.location='../PrimarySale/PrimarySaleView.php'">
						<span class="text-muted"><i class="fa fa-close"></i></span>
						
					</button>
				</div>
			</div>
			
			<div class="card-block">
				<div class="row">
					<div class="col-md-6">
					<!--Form Starts-->
					<form id="EmployeeUploadForm" method="post" action="" enctype="multipart/form-data">
					<?php if($ErrorE!=''){?><div class="alert alert-danger"><?php echo $ErrorE;?></div><?php }?>
					
					<div class="form-group">
						<label class="form-control-label" for="Month">Month <font style="color:#FF0000">*</font></label>
					</div>
					<div class="form-group">
					<select id="Month" name="Month" class="form-control" style="width:70%">
							<option value="-1">SELECT</option>
							   <?php 
							   $pdo = Database::connect();
								$MonthQry=$pdo->prepare("SELECT fym.RecID,fym.MonthName,fy.FinYear FROM fin_year_month fym
														LEFT JOIN fin_year fy ON fy.RecID=fym.FinYearRecID
														WHERE fym.RecID!=-1"); 
								$MonthQry->execute();
								$Result=$MonthQry->fetchAll();
								foreach ($Result as $row)
								{
									$SMonthRecID=$row['RecID'];
									$MonthName=$row['MonthName'];
									$FinYear=$row['FinYear'];
									
								?>			
								<option value="<?php echo $SMonthRecID;?>"><?php echo $FinYear.'-'.$MonthName ?></option>
								<?php	
								}
								?>
							</select>
						</div>
					

					
					<div class="form-group">
						<button type="submit" class="btn btn-outline-danger" name="deletebtn" id="deletebtn" value="Delete"   ><i class="fa fa-trash"></i> Delete </button>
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

</script>
<?php 
include('../../common/footer.php');
?>