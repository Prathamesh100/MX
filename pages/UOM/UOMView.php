<?php
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($UOMMAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ErrorRetain = '';
$UnitOfMeasure = '';


$SelectRTxt1	= "SELECT RecID,UnitOfMeasure,Abbrevation FROM uom WHERE RecID!=-1";



if(isset($_POST['search']))
{

	$UnitOfMeasure = trim($_POST['UnitOfMeasure']);
	

	if($UnitOfMeasure!='')
	{
		$SelectRTxt1.=" AND UnitOfMeasure LIKE '%$UnitOfMeasure%'";
	}
}

$SelectRTxt1.=" ORDER BY UnitOfMeasure";
$SelectRQry1	= $pdo->prepare($SelectRTxt1);
$SelectRQry1->execute();
$SelectRQry1DS1	= $SelectRQry1->fetchAll();


include('../../common/navigationbar.php');
?>

<script type="text/javascript">
</script>
<!-- Breadcrumb -->
<ol class="breadcrumb mb-0">
	<li class="breadcrumb-item">Masters</li>
	<li class="breadcrumb-item">Unit Of Measure</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-balance-scale text-primary"></i>
				<strong class="h5">Unit Of Measure</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						<div class="input-group-btn">
							<div class="btn-group" role="group"> 
								<div class="dropdown dropdown-sm" id="Dropdowndiv" >
									<form name="UOMPage" id="UOMPage" action="UOMView.php" method="post" class="form-horizontal" role="form">
										<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
											<i class="fa fa-filter "></i>&nbsp; Filter
										</button>		
										<div class="dropdown-menu dropdown-menu-right" style="width:200px;">
											<div class="row">
												<div class="col-md-6" style="padding-left:40px;">

													<div class="form-group" align="left" style="border:0px solid #000000">
													<label class="control-label-sm" for="UnitOfMeasure"> Unit Of Measure :</label>
													<input type="text" class="form-control form-control-sm" id="UnitOfMeasure" name="UnitOfMeasure" maxlength="50" placeholder="Name" style="width:160px;" value="<?php echo $UnitOfMeasure;?>" onKeyPress="return onlyAlphabets();">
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
						<button type="button" class="btn btn-success btn-sm" name="newBtn" id="newBtn" onClick="location.href='UOMNew.php?UOMRecID=&Edit='"><i class="fa fa-plus"></i>&nbsp; New</button>
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onClick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				
				
					<form name="UOMPageTable" id="UOMPageTable" action="UOMView.php" method="post" class="form-horizontal" role="form">
					<table class="table table-striped table-bordered table-hover datatable" cellpadding="0" cellspacing="0" >
					<thead>
					<tr>
						

						<th width="50%" id="Viewth" style="text-align:left">Unit Of Measure</th>
						<th width="30%" id="Viewth" style="text-align:left">Abbrevation</th>
						<th id="Viewth" style="text-align:center">Action</th>
					</tr>
					</thead>
					
					<tbody>
					<?php
					
					$SrNo = 1;
					foreach($SelectRQry1DS1 as $row1)
					{
					$RecID				= $row1['RecID'];
					$VUnitOfMeasure		= $row1['UnitOfMeasure'];
					$VAbbrevation		= $row1['Abbrevation'];
					?>
					<tr>
						

						<td id="Viewtd" style="text-align:left"><?php echo $VUnitOfMeasure;?></td>
						<td id="Viewtd" style="text-align:left"><?php echo $VAbbrevation;?></td>
						<td id="Viewtd" style="text-align:center">											
						<button type="button"  class="btn btn-outline-primary btn-sm" onClick="location.href='UOMNew.php?UOMRecID=<?php echo $RecID;?>&Edit=1'" title="Modify"><i class="fa fa-pencil " ></i></button>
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