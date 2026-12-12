<?php
/************************************************************************************************************************
EmployeeRecID in DR header table is the logged In users RecID in NEW mode.
SrNo.   Date        Name    Description
1.      05/06/23    TP      Allow this transaction entry for all users. Not specific to SO.

************************************************************************************************************************/
include '../../common/global.php';
include '../../common/globalrights.php';

$pdo = Database::connect();

if (!$user->is_loggedin())
	$user->redirect('../../index.php');

if($DailyReportTAccess==0)
{
	$user->redirect('../Common/ErrorPage.php');
}

$ErrorRetain = '';
$RegionRecID= $TerritoryRecID = $RegionTerritoryHQRecID= '';
$TrsDateRange= $FilEmployeeRecID = $DRTypeRecID='';

$testdaterange = date('d/m/Y') .' - '. date('d/m/Y');
	



$SelectDocIndexDetailNew	= $pdo->prepare("SELECT d.RecID as DesignationRecID,d.Designation,d.RegionApplicable,d.TerritoryApplicable,
										d.HeadquarterApplicable,r.RegionName,t.TerritoryName,hq.RegionTerritoryHQName,r.RecID AS RegionRecID,
										t.RecID AS TerritoryRecID, hq.RecID AS RegionTerritoryHQRecID,EmployeeName,r.RegionName,e.RecID AS EmployeeRecID
										FROM employee e 
										LEFT JOIN designation d ON d.RecID= e.DesignationRecID
										LEFT JOIN region r ON r.RecID=e.RegionRecID
										LEFT JOIN region_territory t ON t.RecID=e.TerritoryRecID
										LEFT JOIN region_territory_hq hq ON hq.RecID=e.RegionTerritoryHQRecID
										LEFT JOIN user u ON u.EmployeeRecID=e.RecID
										WHERE u.RecID=$LoggedInUser");
$SelectDocIndexDetailNew->execute();
$SelectDocIndexDetailNewDS	= $SelectDocIndexDetailNew->fetch();

$vDesignationRecID		= $SelectDocIndexDetailNewDS['DesignationRecID'];
$vDesignation			= $SelectDocIndexDetailNewDS['Designation'];
$vRegionApplicable		= $SelectDocIndexDetailNewDS['RegionApplicable'];
$vTerritoryApplicable	= $SelectDocIndexDetailNewDS['TerritoryApplicable'];
$vHeadquarterApplicable	= $SelectDocIndexDetailNewDS['HeadquarterApplicable'];
$vTerritoryName			= $SelectDocIndexDetailNewDS['TerritoryName'];
$vRegionTerritoryHQName	= $SelectDocIndexDetailNewDS['RegionTerritoryHQName'];
$vRegionRecID			= $SelectDocIndexDetailNewDS['RegionRecID'];
$vTerritoryRecID		= $SelectDocIndexDetailNewDS['TerritoryRecID'];
$vHeadquarterRecID		= $SelectDocIndexDetailNewDS['RegionTerritoryHQRecID'];
$vEmployeeName			= $SelectDocIndexDetailNewDS['EmployeeName'];
$vEmployeeRecID			= $SelectDocIndexDetailNewDS['EmployeeRecID'];
$vRegionName			= $SelectDocIndexDetailNewDS['RegionName'];

if($vRegionApplicable==1)
$RegionRecID =$vRegionRecID;

if($vTerritoryApplicable==1)
$TerritoryRecID =$vTerritoryRecID;

if($vHeadquarterApplicable==1)
$RegionTerritoryHQRecID =$vHeadquarterRecID;

if(isset($_POST['search']) || isset($_POST['deletebutton']))
{
	$testdaterange 			= trim($_POST['daterange']);
	$RegionRecID	 		= trim($_POST['RegionRecID']);
	/**/$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
	$RegionTerritoryHQRecID	= trim($_POST['RegionTerritoryHQRecID']);/**/
	$FilEmployeeRecID		= trim($_POST['FilEmployeeRecID']);
    $DRTypeRecID			= trim($_POST['DRTypeRecID']);
}

$CheckAnyUnpostedEntryQry = $pdo->prepare("SELECT COUNT(*) AS UnpostedReccount FROM daily_report_header WHERE EmployeeRecID=:EmployeeRecID AND Post=0");
$CheckAnyUnpostedEntryQry->bindValue('EmployeeRecID',$LoggedInUser);
$CheckAnyUnpostedEntryQry->execute();
$CheckAnyUnpostedEntryQryDS = $CheckAnyUnpostedEntryQry->fetch();
$UnpostedReccount = $CheckAnyUnpostedEntryQryDS['UnpostedReccount'];
	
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
      padding:0px;}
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
	<li class="breadcrumb-item">Daily Call Report</li>
	<li class="breadcrumb-item active">View</li>
</ol>

<div class="container-fluid">
	<div class="animated fadeIn">
		<div class="card">
			<div class="card-header">
				<i class="fa fa-calendar-check-o"></i><strong class="h5">Daily Call Report</strong>
					
				<div class="float-right" style="padding-right:70px; vertical-align:middle; padding-top:3px;">
					<div class="row">
						<div class="input-group-btn">
							<div class="btn-group" role="group"> 
								<div class="dropdown dropdown-sm" id="Dropdowndiv" >
									<form name="DailyReportPage" id="DailyReportPage" action="DailyReportView.php" method="post" class="form-horizontal" 
									role="form">
									<input type="hidden" name="LoggedInUser" id="LoggedInUser" value="<?php echo $LoggedInUser ?>"/>
									<input type="hidden" name="LogInDesignationRecID" id="LogInDesignationRecID" value="<?php echo $vDesignationRecID ?>" />
									<input type="hidden" name="RegionApplicable" id="RegionApplicable" value="<?php echo $vRegionApplicable;?>">
									<input type="hidden" name="TerritoryApplicable" id="TerritoryApplicable" value="<?php echo $vTerritoryApplicable;?>">
									<input type="hidden" name="HeadquarterApplicable" id="HeadquarterApplicable" value="<?php echo $vHeadquarterApplicable;?>">
									<input type="hidden" name="RegionRecIDHdn" id="RegionRecIDHdn" value="<?php echo $vRegionRecID;?>">
									<input type="hidden" name="TerritoryRecIDHdn" id="TerritoryRecIDHdn" value="<?php echo $vTerritoryRecID;?>">
									<input type="hidden" name="HQRecIDHdn" id="HQRecIDHdn" value="<?php echo $vHeadquarterRecID;?>">
									
										<button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
											<i class="fa fa-filter "></i>&nbsp;  Filter
										</button>		
										<div class="dropdown-menu dropdown-menu-right" style="width:220px;">
											<div class="row">
											
											
											
											
												<div class="col-md-12" style="padding-left:40px;">
												
												<div class="form-group" align="left" style="border:0px solid #000000;display:none" id="RegionDiv">
													<label class="control-label-sm" for="RegionRecID"> Region :</label>
													<select class="form-control form-control-sm" name="RegionRecID" id="RegionRecID" style="width:175px;" oninput="RegionChangeView(getValueById('RegionRecID',''),'1','1');PopulateEmplyeeonChangeView();" <?php if($vRegionApplicable==1) {?>readonly <?php }?>>
													<option value="">SELECT</option>
													<?php
													$SelectRegionQry = $pdo->prepare("SELECT * FROM region ORDER BY  RegionName");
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
													<div class="form-group" id="RegionTextDiv"  style="display:none">
													<label class="control-label-sm" for="RegionTextDiv"> Region :</label>
														<input type="text" class="form-control form-control" id="RegionText" name="RegionText" style="width:175px;"
														placeholder="Region"  readonly="readonly" value="<?php echo $vRegionName;?>"
														 >	
													</div>
													
													<?php/**/ ?>
													<div class="form-group" align="left" style="border:0px solid #000000;display:none" id="TerritoryDiv">
													<label class="control-label-sm" for="TerritoryRecID"> Territory :</label>
													<select class="form-control form-control-sm" name="TerritoryRecID" id="TerritoryRecID" style="width:175px;" oninput="TerritoryChangeView(getValueById('RegionRecID',''),getValueById('TerritoryRecID',''),'1','1');PopulateEmplyeeonChangeView();">
													<option value="">SELECT</option>
													<?php
													$SelectTerritoryQry = $pdo->prepare("SELECT * FROM region_territory 
																							WHERE RegionRecID=:RegionRecID
																							ORDER BY TerritoryName");
													$SelectTerritoryQry->bindValue('RegionRecID',$RegionRecID);
													$SelectTerritoryQry->execute();
													$SelectTerritoryQryDS = $SelectTerritoryQry->fetchAll();
													foreach($SelectTerritoryQryDS as $rrow)
													{
														$TRecID			= $rrow['RecID'];
														$TTerritoryName	= $rrow['TerritoryName'];
													?>
													<option value="<?php echo $TRecID;?>" <?php if($TRecID==$TerritoryRecID){?> selected="selected"<?php }?>><?php echo $TTerritoryName;?></option>
													<?php
													}
													?>
													</select>
													</div>
                                                    
                                                    
													<div class="form-group" id="TerritoryTextDiv"  style="display:none">
													<label class="control-label-sm" for="TerritoryText"> Territory :</label>
														<input type="text" class="form-control form-control" id="TerritoryText" name="TerritoryText" style="width:175px;"
														placeholder="Territory" readonly="readonly" value="<?php echo $vTerritoryName;?>"
														 >	
													</div>	
													
													<div class="form-group" align="left" style="border:0px solid #000000;display:none" id="HeadquarterDiv">
													<label class="control-label-sm" for="RegionTerritoryHQRecID"> Headquarter :</label>
													<select class="form-control form-control-sm" name="RegionTerritoryHQRecID" id="RegionTerritoryHQRecID" 
													style="width:175px;" oninput="PopulateEmplyeeonChangeView();">
													<option value="">SELECT</option>
													<?php
													$SelectHQQry = $pdo->prepare("SELECT * FROM region_territory_hq 
																					WHERE RegionRecID=:RegionRecID AND RegionTerritoryRecID=:RegionTerritoryRecID
																					ORDER BY RegionTerritoryHQName");
													$SelectHQQry->bindValue('RegionRecID',$RegionRecID);
													$SelectHQQry->bindValue('RegionTerritoryRecID',$TerritoryRecID);
													$SelectHQQry->execute();
													$SelectHQQryDS = $SelectHQQry->fetchAll();
													foreach($SelectHQQryDS as $rrow)
													{
														$HRecID					= $rrow['RecID'];
														$HRegionTerritoryHQName	= $rrow['RegionTerritoryHQName'];
													?>
													<option value="<?php echo $HRecID;?>" <?php if($HRecID==$RegionTerritoryHQRecID){?> selected="selected"<?php }?>><?php echo $HRegionTerritoryHQName;?></option>
													<?php
													}
													?>
													</select>
													</div>
													
													
													
													<div class="form-group" id="HeadquarterTextDiv"  style="display:none">
													<label class="control-label-sm" for="HeadquarterTextDiv"> Headquarter :</label>
														<input type="text" class="form-control form-control" id="HeadquarterText" name="HeadquarterText" style="width:175px;"
														placeholder="Headquarter" readonly="readonly" value="<?php echo $vRegionTerritoryHQName;?>"
														 >	
													</div>
                                                    <?php /**/?>
                                                   
                                                    <div class="form-group" align="left" style="border:0px solid #000000;display:none" id="EmployeeDiv">
													<label class="control-label-sm" for="FilEmployeeRecID"> Employee :</label>
													<select class="form-control form-control-sm" name="FilEmployeeRecID" id="FilEmployeeRecID" style="width:175px;" >
													<option value="">SELECT</option>
													<?php
                                                    if($RegionRecID>0)
                                                    {
                                                    $SelectEmployeeTxt = "SELECT * FROM employee 
                                                                               WHERE RegionRecID=:RegionRecID ";
                                                    if($vTerritoryRecID>0)$SelectEmployeeTxt.=" AND TerritoryRecID=:TerritoryRecID";
                                                    $SelectEmployeeTxt.=" ORDER BY EmployeeName";
													$SelectEmployeeQry = $pdo->prepare($SelectEmployeeTxt);
                                                    //AND DesignationRecID IN(3,7,8,9)//Removed for Manager entry change.
													$SelectEmployeeQry->bindValue('RegionRecID',$RegionRecID);
                                                    if($vTerritoryRecID>0 && $RegionRecID>0)$SelectEmployeeQry->bindValue('TerritoryRecID',$vTerritoryRecID);
													$SelectEmployeeQry->execute();
													$SelectEmployeeQryDS = $SelectEmployeeQry->fetchAll();
													foreach($SelectEmployeeQryDS as $rrow)
													{
														$ERecID			= $rrow['RecID'];
														$EEmployeeName	= $rrow['EmployeeName'];
													?>
													<option value="<?php echo $ERecID;?>" <?php if($ERecID==$FilEmployeeRecID){?> selected="selected"<?php }?>><?php echo $EEmployeeName;?></option>
													<?php
                                                    }
													}
													?>
													</select>
													</div>
                                                    
                                                    <div class="form-group" id="EmployeeTextDiv"  style="display:none">
													<label class="control-label-sm" for="EmployeeText"> Employee :</label>
														<input type="text" class="form-control form-control" id="EmployeeText" name="EmployeeText" style="width:175px;"
														placeholder="Employee" readonly="readonly" value="<?php echo $vEmployeeName;?>"
														 >	
													</div>	
													
                                                    
                                                    
                                                    <div class="form-group " align="left" style="border:0px solid #000000;" id="DRTypeDiv">
													<label class="control-label-sm" for="DRTypeRecID">DR Type </label>
													<select class="form-control form-control-sm" name="DRTypeRecID" id="DRTypeRecID"  style="width:175px;">
													<option value="">SELECT</option>
													<?php
													$SelectDRTQry = $pdo->prepare("SELECT RecID,DRType FROM dr_type ORDER BY DRType");
													$SelectDRTQry->execute();
													$SelectDRTQryDS = $SelectDRTQry->fetchAll();
													foreach($SelectDRTQryDS as $rrow)
													{
														$DRTRecID			= $rrow['RecID'];
														$DRTypeName	= $rrow['DRType'];
													?>
													<option value="<?php echo $DRTRecID;?>" <?php if($DRTRecID==$DRTypeRecID){?> selected="selected"<?php }?>><?php echo $DRTypeName;?></option>
													<?php
													}
													?>
													</select>
												</div>		

													
													<div class="form-group">
														<button type="submit" class="btn btn-primary btn-sm" name="search" value="search"><i class="fa fa-search">
														</i>Search</button>
														&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
														<button type="submit" class="btn btn-outline-danger btn-sm"  id="resetbtn" name="resetbtn" 
														value="resetbtn" >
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
                        
						<button type="button" class="btn btn-success btn-sm" name="newBtn" id="newBtn"  <?php if($UnpostedReccount>0){?>title="Cannot create new DR. Unposted DR present." data-toggle="tooltip" data-placement="bottom" <?php }else{?> onClick="location.href='DailyReportNewEdit.php?Edit=&DRRecID='" <?php }?>> 
						<i class="fa fa-plus"></i>&nbsp; New</button>
                       
                        <!-- below check removed for change Sr.No. 1
                        if($vDesignationRecID==3 || $vDesignationRecID==7 || $vDesignationRecID==8 || $vDesignationRecID==9)-->
					</div>
				</div>
				
				
				<div class="card-actions">
					<button onClick="window.location='../Common/home.php'"><span class="text-muted"><i class="fa fa-close"></i></span></button>
				</div>
			</div>
			
			<div class="card-block" style="padding-top:0%">				

                <div class="row">
                    <div class="col-md-4" style="padding-left:10px; padding-right:7px; padding-top:30px;">
                        <div class="input-group" align="left" style="border:0px solid #000000"> 
						
						<label class="control-label-sm" style="padding-top:1%;"   for="daterange"> DR Date Range :
						<font style="color:#FF0000">*</font></label>
						
						<span class="input-group-addon"><i class="fa fa-calendar"></i></span>
						<input type="text" id="daterange" name="daterange" class="form-control input-sm" placeholder="Date Range" form="DailyReportPage" value="<?php echo $testdaterange;?>" required oninput="this.setCustomValidity('')" style="padding-right:20px; width:10px;"oninvalid="toastr.error('Select DR Date Range!','',{'closeButton':'true'});" onkeypress="return false;">
						&nbsp;&nbsp;
                        </div>
                    </div>
                    
                    <div class="col-md-6" style="padding-left:1px; padding-right:47px; padding-top:30px;"> 
                        <button type="submit" class="btn btn-primary btn-md" name="search" form="DailyReportPage" value="search"><i class="fa fa-search">
						</i>Search</button>
                    </div>
                </div>
											
					<form name="DailyReportPageTable" id="DailyReportPageTable" action="DailyReportView.php" method="post" class="form-horizontal" 
					role="form">
				
					<table id="DailyReportTbl" class="table table-striped table-bordered table-hover datatable compact" cellpadding="0" cellspacing="0" width="100%" >
					<thead>
					<tr>
						<th width="8%" id="Viewth" style="text-align:left">Trs Date</th>
						<th width="8%" id="Viewth" style="text-align:left">Trs No</th>
						<th width="6%" id="Viewth" style="text-align:left">Region</th>
                        <th width="9%" id="Viewth" style="text-align:left">Territory</th>
                        <th width="10%" id="Viewth" style="text-align:left">Headquarter</th>
						<th width="8%" id="Viewth" style="text-align:left">DR Date</th>
						<th width="8%" id="Viewth" style="text-align:left">Duration</th>
                        <th width="7%" id="Viewth" style="text-align:left">DR Type</th>
                        <th width="9%" id="Viewth" style="text-align:left">Call Type</th>
                        <th width="15%" id="Viewth" style="text-align:left">Employee</th>
						<th width="11%" id="Viewth" style="text-align:center">Action</th>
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

var RegionApplicable 		= document.getElementById('RegionApplicable').value;
var TerritoryApplicable 	= document.getElementById('TerritoryApplicable').value;
var HeadquarterApplicable 	= document.getElementById('HeadquarterApplicable').value;

var RegionRecID				= document.getElementById('RegionRecID').value.trim();
/*var TerritoryRecID 			= document.getElementById('TerritoryRecID').value.trim();
var RegionTerritoryHQRecID	= document.getElementById('RegionTerritoryHQRecID').value.trim();*/

var LogInDesignationRecID	= document.getElementById('LogInDesignationRecID').value.trim();
var LoggedInUser			= document.getElementById('LoggedInUser').value.trim();

var FilEmployeeRecID	= document.getElementById('FilEmployeeRecID').value.trim();
var DRTypeRecID			= document.getElementById('DRTypeRecID').value.trim();

//alert(DRTypeRecID);

		 if(RegionApplicable==1)
		 {
			 document.getElementById('RegionTextDiv').style.display= "block";	 
			 var RegionRecID = document.getElementById('RegionRecIDHdn').value.trim();
		 }
		 else
		 {
			document.getElementById('RegionDiv').style.display= "block";
			var RegionRecID = document.getElementById('RegionRecID').value.trim();
		 }
		 
		 /**/if(TerritoryApplicable==1)
		 {
			 document.getElementById('TerritoryTextDiv').style.display= "block";	 
			var TerritoryRecID = document.getElementById('TerritoryRecIDHdn').value.trim();
		 }
		 else
		 {
			document.getElementById('TerritoryDiv').style.display= "block";
		 	var TerritoryRecID = document.getElementById('TerritoryRecID').value.trim();
		 }
		 
		 if(HeadquarterApplicable==1)
		 {
			document.getElementById('HeadquarterTextDiv').style.display= "block";
			var RegionTerritoryHQRecID = document.getElementById('HQRecIDHdn').value.trim();
		 }
		 else
		 {
			document.getElementById('HeadquarterDiv').style.display= "block";
			var RegionTerritoryHQRecID = document.getElementById('RegionTerritoryHQRecID').value.trim();
		 }/**/
    
    
        if(RegionApplicable==1 && TerritoryApplicable==1 && HeadquarterApplicable==1)
		 {
			document.getElementById('EmployeeTextDiv').style.display= "block";
			var FilEmployeeRecID = document.getElementById('LoggedInUser').value.trim();
		 }
		 else
		 {
			document.getElementById('EmployeeDiv').style.display= "block";
			var FilEmployeeRecID = document.getElementById('FilEmployeeRecID').value.trim();
		 }
		
		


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
                    {class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft","orderable": false },
					{class: "Viewtd resultstdleft" ,"orderable": false},
                    {class: "Viewtd resultstdleft" ,"orderable": false},
					{class: "Viewtd resultstdcenter" ,"orderable": false}
					
				  ],
		ajax:{
				url :"getDailyReport.php", // json datasource
				type: "post",  // method  , by default get
				data:{daterange:daterange,RegionRecID:RegionRecID,TerritoryRecID:TerritoryRecID,RegionTerritoryHQRecID:RegionTerritoryHQRecID,LogInDesignationRecID:LogInDesignationRecID,EmployeeRecID:LoggedInUser,RegionApplicable:RegionApplicable,TerritoryApplicable:TerritoryApplicable,HeadquarterApplicable:HeadquarterApplicable,FilEmployeeRecID:FilEmployeeRecID,DRTypeRecID:DRTypeRecID},//TerritoryRecID:TerritoryRecID,RegionTerritoryHQRecID:RegionTerritoryHQRecID,
				
				error: function(jxhr){ // error handling
				alert(jxhr.responseText);
					$(".history-grid-error").html("");
					$(".datatable").append('<tbody class="history-grid-error"><tr><th colspan="10" style="text-align:left">No data found in the server</th></tr></tbody>');					 
					$(".datatable_processing").css("display","none");
					
				}
			},
		serverSide: true,
		paging: true,
		"language": { "emptyTable":  "No data available in table" },
		responsive: true	
 	});
});

</script>
<script type="text/javascript" src="../../js/custom/DailyReport.js"></script>