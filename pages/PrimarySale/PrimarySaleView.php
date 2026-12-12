<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($PrimarySaleTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ErrorRetain = '';
$DocTypeRecID = $RegionRecID= $TerritoryRecID = $RegionTerritoryHQRecID = $ProductRecID= $DistributorRecID = $InvoiceNo = $ProductCode = $UploadDateRange= $TrsDateRange= '';

$testdaterange = date('d/m/Y') .' - '. date('d/m/Y');
	



$SelectRTxt1	= "SELECT fym.MonthName,ps.MonthRecID,ps.RecID AS PSRecID,InvoiceNo,InvoiceDate,d.DistributorCode,d.DistributorName,ppch.ProductCode,
						ps.Quantity,ps.Rate,ps.TotalAmount,ps.UserRecID,fy.FinYear
						FROM primarysale ps

						LEFT JOIN designation des ON des.RecID= e.DesignationRecID
						LEFT JOIN fin_year_month fym ON fym.RecID=ps.MonthRecID
						LEFT JOIN fin_year fy ON fy.RecID=fym.FinYearRecID
						LEFT JOIN distributor d ON d.RecID=ps.DistributorRecID
						LEFT JOIN product_packsize_ch ppch ON ppch.RecID=ps.ProductPackSizeRecID
						LEFT JOIN region R ON R.RecID=ps.RegionRecID
						LEFT JOIN region_territory rt ON rt.RecID=ps.TerritoryRecID
						LEFT JOIN region_territory_hq rthq ON rthq.RecID=ps.HQRecID
						WHERE ps.RecID!=-1";




if(isset($_POST['search']) || isset($_POST['deletebutton']))
{
	$testdaterange 			= trim($_POST['daterange']);
	

	$DistributorRecID		= trim($_POST['DistributorRecID']);
	$InvoiceNo				= trim($_POST['InvoiceNo']);
	$ProductCode			= trim($_POST['ProductCode']);	

}


/*

if(isset($_POST['deleteBtn']))
{
   
	$PrimarySale	= $_POST['PrimarySale'];
	$Active=0;
	if($PrimarySale!='')
	{

		foreach($PrimarySale as $key=>$obj)
		{
	
			
                if(isset($obj['Active']))
                {
                    $Active=1;
                }
                else
                {
                    $Active=0;
                }
										
					//Check if User Role is assigned to any user
					$CheckRefIntegrityValue	= CheckRefIntegrity('employee_user_role','UserRoleRecID',$key);
					
					if($CheckRefIntegrityValue==TRUE)
					{
						$Error = 'Cannot delete this User Role';
					}
					else
					{
                if($Active=1)
                {
						$DeleteRecord	= $pdo->prepare("DELETE FROM primarysale WHERE RecID=:key");
						$DeleteRecord->bindValue('key',$key);
						$DeleteRecord->execute();
                }
					
	
					
					//}
			//}
		}
	}
}
*/	
include('../../common/navigationbar.php');
?>
<style>
.resultstdright
{
	text-align:right; 
	vertical-align:middle;
	padding:0px;
}
.resultstdleft
{
	text-align:left; 
	vertical-align:middle;
	padding:0px;
}
.resultstdcenter
{
	text-align:center; 
	vertical-align:middle;
	padding: 0px;
}

.Viewtd
{
padding-bottom:2px;
padding-top:2px;
padding-right:4px;
padding-left:4px;
}

  th, td { white-space: nowrap !important;
  padding:0px;
  div.dataTables_wrapper {
        width: 400px !important;
        margin: 0 auto; }
  

  
</style>
<link href="../../css/jquery.dataTables.min.css" rel="stylesheet">
<script type="text/javascript">
</script>
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Transaction</li>
	<li class="breadcrumb-item">Primary Sale</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="glyphicons glyphicons-charts"></i><strong class="h5">Primary Sale</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						<div class="input-group-btn">
							<div class="btn-group" role="group"> 
								<div class="dropdown dropdown-sm" id="Dropdowndiv" >
									<form name="PrimarySalePage" id="PrimarySalePage" action="PrimarySaleView.php" method="post" class="form-horizontal" 
									role="form">
									
										<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
											<i class="fa fa-filter "></i>&nbsp; Advance Filter
										</button>		
										<div class="dropdown-menu dropdown-menu-right" style="width:220px;">
											<div class="row">
											
											
											
											
												<div class="col-md-12" style="padding-left:40px;">
												
													<div class="form-group" id="DistributorDiv" >
													<label class="form-control-label" for="DistributorRecID">Distributor :</label>
													<select class="form-control form-control-sm" name="DistributorRecID" id="DistributorRecID" 
													oninvalid="toastr.error('Select Distributor!','',{'closeButton':'true'});"  style="width:175px;" >
													<option value="">SELECT</option>
													<?php
													$SelectEmployeeTxt = "SELECT * FROM distributor 	
																		  WHERE RecID!=-1 AND Active=1 ";
																		  
												
													$SelectEmployeeTxt.=" ORDER BY DistributorName ";
													$SelectEmployeeQry	 =$pdo->prepare($SelectEmployeeTxt);										
													
													
													$SelectEmployeeQry->execute();
													$SelectEmployeeQryDS = $SelectEmployeeQry->fetchAll();
													foreach($SelectEmployeeQryDS as $erow)
													{
														$ERecID					= $erow['RecID'];
														$EDistributorName		= $erow['DistributorName'];
													?>
					
													<option value="<?php echo $ERecID;?>" <?php if($ERecID==$DistributorRecID){?> selected="selected"<?php }?>><?php echo $EDistributorName;?></option>
													<?php
													}
													?>
													</select>
												</div>
												
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="InvoiceNo"> Invoice No :</label>
													<input type="text" class="form-control form-control-sm" id="InvoiceNo" name="InvoiceNo" 
													placeholder="Invoice No" style="width:175px;" value="<?php echo $InvoiceNo;?>"
													 onKeyPress="return onlyAlphabetwithDot();">
													</div>
													
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="ProductCode"> Product Code :</label>
													<input type="text" class="form-control form-control-sm input-sm"  name="ProductCode" 
													id="ProductCode" list="ProductList" style="width:175px;"
												  value="<?php echo $ProductCode; ?>"   />
													<datalist id="ProductList">
													<?php 
																$SelectProductQry ="SELECT RecID, ProductCode as PC,AliasProductCode as PC FROM product_packsize_ch 
																					WHERE RecID!=-1 ";
																$PT = $pdo->prepare($SelectProductQry);
																$PT->execute();
																$Data = $PT->fetchAll(PDO::FETCH_ASSOC);
																
														foreach($Data as $Drow)
															{
																$CmbProductRecID =$Drow['RecID'];
																//$CmbProductName =$Drow['ProductCode'];
																$CmbProductName =$Drow['PC'];
																
																?>
																<option value="<?php echo $CmbProductName;?>"  <?php if($CmbProductName  == $ProductRecID) {  ?>  selected="selected" <?php } ?>>
																<?php	
																		
																}
												 				?>
												</datalist>
													</div>
													
                                                    
                                                    
                                                   <!-- <div class="col-md-12" style="padding-left:40px;">
												
													<div class="form-group" id="CategoryDiv" >
													<label class="form-control-label" for="Category">Category :</label>
													<select class="form-control form-control-sm" name="Category" id="Category" 
													oninvalid="toastr.error('Select Category!','',{'closeButton':'true'});"  style="width:175px;" >
													<option value="">SELECT</option>
													<option value="" ></option>
													<?php
													/*}
													*/ ?>
													</select>
												</div>-->
													
													
													<div class="form-group">
														<button type="submit" class="btn btn-primary btn-sm" name="search" value="search"><i class="fa fa-search">
														</i>Search</button>
														&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														<button type="submit" class="btn btn-outline-danger btn-sm"  id="resetbtn" name="resetbtn" 
														value="resetbtn" onclick="return resetPrimarySale();">
															<i class="fa fa-undo"></i> Reset
														</button>
													</div>
													
													
													
												</div>	
											
											</div>
										</div>
									</form>
								</div>
							</div>
						</div>
						&nbsp;&nbsp;
						<button type="button" class="btn btn-warning btn-sm" name="uploadBtn" id="uploadBtn" onClick="location.href='PrimarySaleUpload.php'"> 
						<i class="fa fa-upload"></i>&nbsp; Upload</button>
                        &nbsp;&nbsp;
                        <form name="PrimarySaleDeletePage" id="PrimarySaleDeletePage" action="PrimarySaleView.php" method="post" class="form-horizontal" role="form">
                        <button type="button" class="btn btn-danger btn-sm" name="deleteBtn" id="deleteBtn" onclick="return BulkDelete();" > 
						<i class="fa fa-trash"></i>&nbsp; Bulk Delete </button>
                        </form>
                        <!--&nbsp;&nbsp;
						<button type="button" class="btn btn-danger btn-sm" name="deleteBtn" id="deleteBtn" onClick="location.href='PrimarySaleDelete.php'"> 
						<i class="fa fa-trash"></i>&nbsp; Delete All</button>-->
						
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onClick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				
				
				<div class="col-md-6 row" style="padding-left:10px; padding-right:47px; padding-top:30px;">
											
											
						<div class="input-group" align="left" style="border:0px solid #000000"> 
						
						<label class="control-label-sm" style="padding-top:1%;"   for="daterange"> Invoice Date Range :
						<font style="color:#FF0000">*</font></label>
						
						<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
						<input type="text" id="daterange" name="daterange" class="form-control input-sm" placeholder="Date Range"  form="PrimarySalePage"
						value="<?php echo $testdaterange;?>" required oninput="this.setCustomValidity('')" style="padding-right:20px; width:10px;"
						 oninvalid="toastr.error('Select Invoice Date Range!','',{'closeButton':'true'});" onkeypress="return false;">
						&nbsp;&nbsp;
						<button type="submit" class="btn btn-primary btn-sm" name="search" form="PrimarySalePage" value="search"><i class="fa fa-search">
						</i>Search</button>
						</div>
						
						
				</div>
											
					<form name="PrimarySalePageTable" id="PrimarySalePageTable" action="PrimarySaleView.php" method="post" class="form-horizontal" 
					role="form">
				
					<table id="PrimarySaleTbl" class="table table-striped table-bordered table-hover datatable compact" cellpadding="0" cellspacing="0" width="100%" >
					<thead>
					<tr>
						<th width="9%" id="Viewth" style="text-align:left">Month</th>
						<th width="10%" id="Viewth" style="text-align:left">Invoice No.</th>
						<th width="10%" id="Viewth" style="text-align:left">Invoice Date</th>
						<th width="12%" id="Viewth" style="text-align:left">Distributor Code</th>
						<th width="18%" id="Viewth" style="text-align:left">Distributor Name</th>
						<th width="10%" id="Viewth" style="text-align:left">Prod. Code</th>
						<th width="10%" id="Viewth" style="text-align:left">Alias Prod. Code</th>
						<th width="10%" id="Viewth" style="text-align:left">Product Name</th>
						<th width="10%" id="Viewth" style="text-align:left">Mfg Date</th>
						<th width="10%" id="Viewth" style="text-align:left">Expiry Date</th>
						<th width="9%" id="Viewth" style="text-align:left">Quantity</th>
                        <th width="9%" id="Viewth" style="text-align:left">Pending Quantity</th>
						<th width="9%" id="Viewth" style="text-align:left">Rate</th>
						<th width="10%" id="Viewth" style="text-align:left">Total Amount</th>
                        <th width="9%" id="Viewth" style="text-align:left">Category</th>
						<th width="10%" id="Viewth" style="text-align:center">Action</th>
					</tr>
					</thead>
					
					<tbody>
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

$(document).ready(function() {


var daterange				= document.getElementById('daterange').value.trim();

//var RegionRecID				= document.getElementById('RegionRecID').value.trim();
//var TerritoryRecID 			= document.getElementById('TerritoryRecID').value.trim();
//var RegionTerritoryHQRecID	= document.getElementById('RegionTerritoryHQRecID').value.trim();
var DistributorRecID	 	= document.getElementById('DistributorRecID').value.trim();
var InvoiceNo	 			= document.getElementById('InvoiceNo').value.trim();
var ProductCode			 	= document.getElementById('ProductCode').value.trim();


//var DocDateRange	 	= document.getElementById('DocDateRange');
//var UDRange	 			= document.getElementById('UDRange');


	$('.datatable').DataTable( {
		scrollY:        "362px",
		scrollX:        true,
		scrollCollapse: true,
		destroy:true,
		processing: true,
		"order": false,
		"sDom": "<'row mb-1'<'col-sm-6'l><'col-sm-6'f>r>t<'row'<'col-sm-6'i><'col-sm-6 center'p>>",
		renderer: 'bootstrap',
		"select": {style: 'single'},
		columns: [
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdright" ,"orderable": false},
					{class: "Viewtd resultstdright" ,"orderable": false},
					{class: "Viewtd resultstdright" ,"orderable": false},
                    {class: "Viewtd resultstdright" ,"orderable": false},
                    {class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdcenter","orderable": false}
					
				  ],
		ajax:{
				url :"getPrimarySale.php", // json datasource
				type: "post",  // method  , by default get
				data:{daterange:daterange,DistributorRecID:DistributorRecID,InvoiceNo:InvoiceNo,ProductCode:ProductCode},
				
				error: function(jxhr){ // error handling
				alert(jxhr.responseText);
					$(".history-grid-error").html("");
					$(".datatable").append('<tbody class="history-grid-error"><tr><th colspan="16" style="text-align:left">No data found in the server</th></tr></tbody>');					 
					$(".datatable_processing").css("display","none");
					
				}
			},
		serverSide: true,
		paging: true,
		"language": { "emptyTable":     "No data available in table" },
		responsive: true	
 	});
});

</script>
<script type="text/javascript" src="../../js/custom/PrimarySale1.2.js"></script>