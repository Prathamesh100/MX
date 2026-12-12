<?php
include '../../common/global.php';
include '../../common/globalrights.php';
ini_set('max_input_vars','2000');
$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');
	
$Error 				= '';
$Edit				= $_GET['Edit'];
$PriceListRecID		= $_GET['PriceListRecID'];
$ProductSegmentRecID=$_GET['ProductSegmentRecID'];


if($PriceListTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}


$Array1[]='';
$valid=0;

	$SelectPriceListHeaderTxt = "SELECT * FROM price_list_header
								WHERE RecID=:PriceListRecID";
	$SelectPriceListHeaderQry = $pdo->prepare($SelectPriceListHeaderTxt);
	$SelectPriceListHeaderQry->bindValue('PriceListRecID', $PriceListRecID);
	$SelectPriceListHeaderQry->execute();
	$SelectPriceListHeaderQryDS	= $SelectPriceListHeaderQry->fetchAll();
	foreach($SelectPriceListHeaderQryDS as $row)
	{
		$PriceListName			= $row['PriceListName'];

	}
	
		
if($PriceListRecID!='')
{

			 $SelectPriceListDetailsQry = 'SELECT plc.RecID,p.ProductName,ppc.ProductCode,
														CASE WHEN ps.PackSize>1 AND ps.UnitSize>1 THEN CONCAT(ps.UnitSize," X ",ps.PackSize, " ",u.Abbrevation) 
														WHEN ps.PackSize=1 AND ps.UnitSize>1 THEN CONCAT(ps.UnitSize," ",u.Abbrevation) 
														WHEN ps.PackSize>1 AND ps.UnitSize=1 THEN CONCAT(ps.PackSize," ",u.Abbrevation) 
														ELSE CONCAT("1 ",u.Abbrevation) END AS PackSize,
														plc.OldListPrice,plc.NewListPrice 
													    FROM price_list_child plc 
														LEFT JOIN product_packsize_ch ppc ON ppc.RecID=plc.ProductPackSizeRecID
														LEFT JOIN product p ON p.RecID=plc.ProductRecID
														LEFT JOIN pack_size ps ON ps.RecID=ppc.PackSizeRecID
														LEFT JOIN uom u ON u.RecID=ps.UOMRecID
														WHERE ppc.Active=1';
			
				$seq = $pdo->prepare($SelectPriceListDetailsQry);
		
				$seq->execute();
				$NRows = $seq->rowCount();
				
								
				
}

if(isset($_POST['search']))
{
	$ProductSegmentRecID=$_POST['ProductSegmentRecID'];
	/*if($Edit!=2)
	{*/
		$CallProcedure = $pdo->prepare("CALL GeneratePriceListChild(:PriceListHeaderRecID,:ProductSegmentRecID)");
		$CallProcedure->execute(array(':PriceListHeaderRecID'=>$PriceListRecID,':ProductSegmentRecID'=>$ProductSegmentRecID));
	//}
	if(!headers_sent())	
	{

		header("Location:PriceListProduct.php?PriceListRecID=$PriceListRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID");
	}
	else
	{
		echo "<script>window.location.href='PriceListProduct.php?PriceListRecID=$PriceListRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID';</script>";
	}	
}
	
	
if((isset($_POST['SaveBtn'])))

{

$ProductSegmentRecID=$_POST['ProductSegmentRecID'];
	if(isset($_POST['ProductPriceListDetails']))
		{
			$selectedRecordRecID=$_POST['ProductPriceListDetails'];
			
			
			foreach($selectedRecordRecID as $key=>$obj)
			{
				
				if(isset($obj['NewListPrice']))
				{
				$Updated_NewListPrice	   =  ($obj['NewListPrice']); 
				
				if(isset($obj['check']))
				{
					$Updated_check      = 1;
				}
				else
				{
					$Updated_check      = 0;
				}
				
				
				if(( ($Updated_check==1)&&(($Updated_NewListPrice=='0')||($Updated_NewListPrice==''))))
				{
				$ErrorMessage='Please Enter Valid New Price List';
				$valid=false;
				}
			
				if($valid==true)
				
				{
						
						$UPDATEQry = $pdo->prepare("UPDATE price_list_child SET NewPriceList=:Updated_NewListPrice WHERE RecID = :key");
						
						$UPDATEQry->execute(array(':Updated_NewListPrice'=>$Updated_NewListPrice,':key'=>$key));
						
		
				}

			}
		}
	}

if(!headers_sent())	
	{

		header("Location:PriceListProduct.php?PriceListRecID=$PriceListRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID");
	}
	else
	{
		echo "<script>window.location.href='PriceListProduct.php?PriceListRecID=$PriceListRecID&Edit=$Edit&ProductSegmentRecID=$ProductSegmentRecID';</script>";
	}	
}



if(isset($_POST['Back']))
{
			if(!headers_sent())	
			{
				header("Location:PriceListNew.php?PriceListRecID=$PriceListRecID&Edit=$Edit");
			}
			else
			{
				echo "<script>window.location.href='PriceListNew.php?PriceListRecID=$PriceListRecID&Edit=$Edit';</script>";
			}
}
/*
if(isset($_POST['Refresh']))
{

			$insert_query=" INSERT INTO price_list_child(PriceListHeaderRecID,ProductRecID,ProductPackSizeRecID,OldListPrice,NewListPrice)
							SELECT :PriceListHeaderRecID,ProductRecID,RecID,ListPrice,ListPrice FROM product_packsize_ch 
							WHERE RecID NOT IN (SELECT ProductPackSizeRecID FROM price_list_child WHERE PriceListHeaderRecID=:PriceListHeaderRecID)";
								
			$iq = $pdo->prepare($insert_query);
			$iq->bindValue('PriceListHeaderRecID', $PriceListRecID);
			$iq->execute();

}*/
include('../../common/navigationbar.php');
?>

<script type="text/javascript">



</script>

<Body style="min-width:500px;">
<!-- Breadcrumb -->
	<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item"><a href="../PriceList/PriceListView.php">Price List</a>
	</li>
	<li class="breadcrumb-item active"><?php if($Edit==1){?>Modify<?php }else if($Edit==2){?>Read Only<?php }else{?>New<?php }?></li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-list-alt text-primary"></i><strong class="h5"> Price List </strong>
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
					<div class="input-group-btn">
							<div class="btn-group" role="group"> 
								<div class="dropdown dropdown-sm" id="Dropdowndiv" >
									<form name="PriceListChildForm" id="PriceListChildForm" action="PriceListProduct.php?Edit=<?php echo $Edit; ?>&PriceListRecID=<?php echo $PriceListRecID ?>&ProductSegmentRecID=<?php echo $ProductSegmentRecID ?>" method="post" class="form-horizontal" role="form">
										<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
											<i class="fa fa-filter "></i>&nbsp; Filter
										</button>		
										<div class="dropdown-menu dropdown-menu-right" style="width:200px;">
											<div class="row">
												<div class="col-md-6" style="padding-left:40px;">    
												<label class="control-label-sm" for="ProductSegmentRecID"> Product Segment :</label>
												<select class="form-control form-control-sm" name="ProductSegmentRecID" id="ProductSegmentRecID" style="width:160px;">
						
												<?php
												$SelectProductSegmentQry = $pdo->prepare("SELECT * FROM productsegment ORDER BY ProductSegment");
												$SelectProductSegmentQry->execute();
												$SelectProductSegmentQryDS = $SelectProductSegmentQry->fetchAll();
												foreach($SelectProductSegmentQryDS as $rrow)
												{
													$PSRecID		= $rrow['RecID'];
													$PSProductSegment	= $rrow['ProductSegment'];
												?>
												<option value="<?php echo $PSRecID;?>" <?php if($PSRecID==$ProductSegmentRecID){?> selected="selected"<?php }?>><?php echo $PSProductSegment;?></option>
												<?php
												}
												?>
												</select>
												<br/>
					</div>
					</div>
											<div class="form-group"  style="padding-left:30px;">
												<button type="submit" class="btn btn-primary btn-sm" name="search" value="search"><i class="fa fa-search"></i>Search</button>
											</div>
											
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>
				</div>
				<div class="card-actions">
					<button onClick="window.location='../PriceList/PriceListView.php'">
					<span class="text-muted"><i class="fa fa-close"></i></span>
					</a>
					</button>
				</div>
			</div>
			
			
			<form id="PriceListChildForm" method="post" action="PriceListProduct.php?Edit=<?php echo $Edit;?>&PriceListRecID=<?php echo $PriceListRecID; ?>&ProductSegmentRecID=<?php echo $ProductSegmentRecID;?>" enctype="multipart/form-data">
			<input type="hidden" name="PriceListRecID" id="PriceListRecID" value="<?php echo $PriceListRecID ?>"/>
			<input type="hidden" name="ProductSegmentRecID" id="ProductSegmentRecID" value="<?php echo $ProductSegmentRecID ?>"/>
			
			<input type="hidden" name="Edit" id="Edit" value="<?php echo $Edit ?>" />
			<div class="card-block">
			<?php if($Error!=''){?><div class="alert alert-danger"><?php echo $Error;?></div><?php }?>
				<div class="row" >
	<div class="col-sm-4">
		<div class="callout callout-info">
			<small class="text-muted">Price List</small>
			<br>
			<strong class="h5"><?php echo $PriceListName;?></strong>
			<div class="chart-wrapper">
				<canvas id="sparkline-chart-1" width="100" height="30"></canvas>
			</div>
		</div>
	</div>
	
				<br/>
			<div class="col-md-12" style="padding-left:2%;">
			
		</div>
		
						<div class="col-md-12">
							<div class="form-group" align="center">
							<div style="width:100%;">
								<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
								<thead>
								<tr>
								<th style="width:7%;">Sr No</th>
								<th style="width:35%;">Product Name</th>
								<th style="width:12%;">Product Code</th>
								<th style="width:13%;">Pack Size</th>
								<th style="width:12%;">Old List Price</th>
								<th style="width:15%;">New List Price</th>
								<th style="width:15%;"></th>
								</tr>
								</thead>
								<tbody>
								
								</tbody>
								</table>
								</div>
							</div>
							

							<div>&nbsp;</div>	
							
							<div class="form-group" align="center">
							<button type="submit" class="btn btn-secondary" name="Back" id="Back" value="Back" >Back
								</button>
								&nbsp;
								<button type="submit" class="btn btn-primary" name="SaveBtn" id="SaveBtn" value="SaveBtn" onClick="AddEditedRecordsInChild();" <?php if($Edit==2){?> disabled="disabled" <?php }?> ><i class="fa fa-check">&nbsp;</i>Save
								</button>
							</div>

						</div>
						
	
						
				</div>
			</div>
			</form>
		</div>
	</div>
</div>
<?php 
include('../../common/footer.php');
?>
<script src="../../js/custom/PriceListChild.js"></script>