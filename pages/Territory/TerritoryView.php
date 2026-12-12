<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($TerritoryMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ErrorRetain = '';
$RegionRecID = $TerritoryName = '';


$SelectRTxt1	= "SELECT rt.RecID AS RTRecID,RegionRecID,TerritoryName,RegionName
						FROM region_territory rt
						LEFT JOIN region r ON r.RecID=rt.RegionRecID
						WHERE rt.RecID!=-1";



if(isset($_POST['search']))
{
	$RegionRecID 	= trim($_POST['RegionRecID']);
	$TerritoryName 	= trim($_POST['TerritoryName']);
	
	
	if($RegionRecID!='')
	{
		$SelectRTxt1.=" AND RegionRecID=:RegionRecID";
	}
	
	if($TerritoryName!='')
	{
		$SelectRTxt1.=" AND TerritoryName LIKE '%$TerritoryName%'";
	}
}

$SelectRTxt1.=" ORDER BY RegionName,TerritoryName";
$SelectRQry1	= $pdo->prepare($SelectRTxt1);

if($RegionRecID!='')
{
$SelectRQry1->bindValue('RegionRecID',$RegionRecID);
}

$SelectRQry1->execute();
$SelectRQry1DS1	= $SelectRQry1->fetchAll();


include('../../common/navigationbar.php');
?>

<script type="text/javascript">
</script>
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item">Territory</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="icon-location-pin text-primary"></i>
				<strong class="h5">Territory</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						<div class="input-group-btn">
							<div class="btn-group" role="group"> 
								<div class="dropdown dropdown-sm" id="Dropdowndiv" >
									<form name="TerritoryPage" id="TerritoryPage" action="TerritoryView.php" method="post" class="form-horizontal" role="form">
										<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
											<i class="fa fa-filter "></i>&nbsp; Filter
										</button>		
										<div class="dropdown-menu dropdown-menu-right" style="width:200px;">
											<div class="row">
												<div class="col-md-6" style="padding-left:40px;">
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="RegionCode"> Region :</label>
													<select class="form-control form-control-sm" name="RegionRecID" id="RegionRecID" style="width:160px;">
													<option value="">SELECT</option>
													<?php
													$SelectRegionQry = $pdo->prepare("SELECT * FROM region ORDER BY RegionName");
													$SelectRegionQry->execute();
													$SelectRegionQryDS = $SelectRegionQry->fetchAll();
													foreach($SelectRegionQryDS as $rrow)
													{
														$RRecID			= $rrow['RecID'];
														$RRegionName	= $rrow['RegionName'];
													?>
													<option value="<?php echo $RRecID;?>" <?php if($RRecID==$RegionRecID){?> selected="selected"<?php }?>><?php echo $RRegionName;?></option>
													<?php
													}
													?>
													</select>
													</div>
													
													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="RegionName"> Territory :</label>
													<input type="text" class="form-control form-control-sm" id="TerritoryName" name="TerritoryName" maxlength="50" placeholder="Territory" style="width:160px;" value="<?php echo $TerritoryName;?>" onKeyPress="return checkAlphaNumeric();">
													</div>
											
													<div class="form-group">
														<button type="submit" class="btn btn-primary btn-sm" name="search" value="search"><i class="fa fa-search"></i>Search</button>
														&nbsp;&nbsp;
														<button type="submit" class="btn btn-outline-danger btn-sm"  id="resetbtn" name="resetbtn" value="resetbtn">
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
						<button type="button" class="btn btn-success btn-sm" name="newBtn" id="newBtn" onclick="location.href='TerritoryNew.php?TerritoryRecID=&Edit='"><i class="fa fa-plus"></i>&nbsp; New</button>
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onclick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				
				
					<form name="TerritoryPageTable" id="TerritoryPageTable" action="TerritoryView.php" method="post" class="form-horizontal" role="form">
					<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						
						<th width="50%" id="Viewth" style="text-align:left">Region</th>
						<th width="50%" id="Viewth" style="text-align:left">Territory</th>
						<th id="Viewth" style="text-align:center">Action</th>
					</tr>
					</thead>
					
					<tbody>
					<?php
					
					$SrNo = 1;
					foreach($SelectRQry1DS1 as $row1)
					{
					$RTRecID			= $row1['RTRecID'];
					$VRegionRecID		= $row1['RegionRecID'];
					$VRegionName		= $row1['RegionName'];
					$VTerritoryName		= $row1['TerritoryName'];
					?>
					<tr>
						
						<td id="Viewtd" style="text-align:left"><?php echo $VRegionName;?></td>
						<td id="Viewtd" style="text-align:left"><?php echo $VTerritoryName;?></td>
						<td id="Viewtd" style="text-align:center">											
						<button type="button" class="btn btn-outline-primary btn-sm" onclick="location.href='TerritoryNew.php?TerritoryRecID=<?php echo $RTRecID;?>&Edit=1'" title="Modify"><i class="fa fa-pencil " ></i></button>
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