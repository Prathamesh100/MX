<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');

// storing  request (ie, get/post) global array to a variable  
$requestData			= $_REQUEST; // mandatory

$Month		 			= trim($_POST['Month']);
$RegionRecID 			= trim($_POST['RegionRecID']);
$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
$RegionTerritoryHQRecID	= trim($_POST['RegionTerritoryHQRecID']);

$LogInDesignationRecID = trim($_POST['LogInDesignationRecID']); 

$SORecID		 			= trim($_POST['SORecID']);
/*
$testdaterange			= '13/03/2018 - 13/03/2018';
$uploadeddaterange 		= '13/03/2018 - 13/03/2018';
$RegionRecID 			= '';
$TerritoryRecID 		= '';
$RegionTerritoryHQRecID	= '';
$Status					= 'InActive';
$Customer				= '';
$DocumentNo				= '';

$DocumentTypeRecID		= 1;
$DocDateRange			= 1;
$UDRange				= 1;
*/

$columns = array( 
// datatable column index  => database column name
	0 => 'FinYear', 
	1 => 'MonthName',
	2 => 'RegionName',
	3 => 'TerritoryName',
	4 => 'RegionTerritoryHQName',
	5 => 'EmployeeName',


);

// getting total number records without any search

$SelectRTxt1 = "SELECT rsh.RecID as RSRecID,fym.MonthName,fy.FinYear,R.RegionName,rt.TerritoryName,rthq.RegionTerritoryHQName,Post , EmployeeName,NoChildPost
					FROM retail_sale_header rsh
					LEFT JOIN fin_year_month fym ON fym.RecID=rsh.FinYearMonthRecID
					LEFT JOIN fin_year fy ON fy.RecID=fym.FinYearRecID
					LEFT JOIN region R ON R.RecID=rsh.RegionRecID
					LEFT JOIN region_territory rt ON rt.RecID=rsh.TerritoryRecID
					LEFT JOIN region_territory_hq rthq ON rthq.RecID=rsh.HeadquarterRecID
					LEFT JOIN employee e on rsh.SORecID=e.RecID
					WHERE rsh.RecID!=-1 ";
	
	if($SORecID!='' && ($LogInDesignationRecID!=5 && $LogInDesignationRecID!=1 && $LogInDesignationRecID!=2 && $LogInDesignationRecID!=6))
	{
		$SelectRTxt1.=" AND rsh.SORecID=$SORecID";
	}
	
	if($Month!='')
	{
		$SelectRTxt1.=" AND fym.RecID=$Month";
	}
	if($RegionRecID!='')
	{
		$SelectRTxt1.=" AND rsh.RegionRecID=$RegionRecID";
	}
	
	if($TerritoryRecID!='')
	{
		$SelectRTxt1.=" AND rsh.TerritoryRecID=$TerritoryRecID";
	}
	
	if($RegionTerritoryHQRecID!='')
	{
		$SelectRTxt1.=" AND rsh.HeadquarterRecID=$RegionTerritoryHQRecID";
	}
	


//echo $SelectRTxt1;

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$totalData 		= count($SelectCusQryDS);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/

if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  ( fy.FinYear LIKE '%".$requestData['search']['value']."%' OR fym.MonthName LIKE '%".$requestData['search']['value']."%' OR R.RegionName LIKE '".$requestData['search']['value']."%' OR rt.TerritoryName LIKE '%".$requestData['search']['value']."%' OR rthq.RegionTerritoryHQName LIKE '%".$requestData['search']['value']."%' OR e.EmployeeName LIKE '%".$requestData['search']['value']."%')";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records


$SelectRTxt1.=" ORDER BY fym.RecID DESC LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


$data = array();
foreach($SelectCusQryDS as $row)
 {  
 	$RSRecID 			= $row['RSRecID'];
	$Post	 			= $row['Post'];
	$NoChildPost        = $row['NoChildPost'];

	

	//$InvoiceCount 	= count($CheckQryDS);

							

	
 	// preparing an array
	$nestedData			= array(); 
	$nestedData[]		= $row['FinYear'];	
	$nestedData[]		= $row['MonthName'];

	$nestedData[]		= $row['RegionName'];
	$nestedData[]		= $row['TerritoryName'];
	$nestedData[]		= $row['RegionTerritoryHQName'];
	$nestedData[]		= $row['EmployeeName'];

$ButtonVal = '';
	if(($Post==0 && $NoChildPost==0) && ($LogInDesignationRecID!=1 && $LogInDesignationRecID!=2 && $LogInDesignationRecID!=6)) // $LogInDesignationRecID!=5 &&
	{ 
	$ButtonVal.= '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify"  onclick="location.href=\'RetailSaleChild.php?RetailSaleRecID='.$RSRecID.'&Edit=1&BtnType=Edit\'"><i class="fa fa-pencil"></i></button>';
	}
	else
	{
	$ButtonVal.= '<button type="button" class="btn btn-outline-warning btn-sm" title="View"  onclick="location.href=\'RetailSaleChild.php?RetailSaleRecID='.$RSRecID.'&Edit=2&BtnType=View\'"><i class="fa fa-eye"></i></button>';
	}
	$ButtonVal.= '&nbsp;&nbsp';
	
	
	if($Post==0 && $LogInDesignationRecID!=5 && $LogInDesignationRecID!=2 && $LogInDesignationRecID!=6)
	{
	$ButtonVal.='<button type="button" class="btn btn-outline-success btn-sm" title="Add"  onclick="location.href=\'RetailSaleChild.php?RetailSaleRecID='.$RSRecID.'&Edit=1&BtnType=AddP\'"><i class="fa fa-plus"></i></button>
	';
	}
	$nestedData[]		= $ButtonVal;
	
	$data[] = $nestedData;	
}

//$Time  = explode(".",$UpdatedTime); 

$json_data = array(
			"draw"            => intval( $requestData['draw'] ),   // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw. 
			"recordsTotal"    => intval( $totalData ),  // total number of records
			"recordsFiltered" => intval( $totalFiltered ), // total number of records after searching, if there is no searching then totalFiltered = totalData
			"data"            => $data   // total data array
			);

echo json_encode($json_data);  // send data as json format

?>