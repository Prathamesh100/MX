<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');

// storing  request (ie, get/post) global array to a variable  
$requestData			= $_REQUEST; // mandatory
$RegionRecID 			= trim($_POST['RegionRecID']);
$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
$RegionTerritoryHQRecID	= trim($_POST['RegionTerritoryHQRecID']);
$Status					= trim($_POST['Status']);
$EmployeeCode			= trim($_POST['EmployeeCode']);
$EmployeeName			= trim($_POST['EmployeeName']);





$columns = array( 
// datatable column index  => database column name
	0 => 'RegionName', 
	1 => 'TerritoryName',
	2 => 'RegionTerritoryHQName',
	3 => 'EmployeeCode',
	4 => 'EmployeeName',
	5 => 'Username',
	6 => 'Designation',
);

// getting total number records without any search

$SelectRTxt1 = "SELECT e.RecID AS ERecID,RegionName,TerritoryName,RegionTerritoryHQName,EmployeeCode,EmployeeName,Username,Designation
					FROM employee e
					LEFT JOIN region r ON r.RecID=e.RegionRecID
					LEFT JOIN region_territory rt ON rt.RecID=e.TerritoryRecID
					LEFT JOIN region_territory_hq rthq ON rthq.RecID=e.RegionTerritoryHQRecID
					LEFT JOIN designation d ON d.RecID=e.DesignationRecID
					WHERE e.RecID!=-1";
					

if($RegionRecID!='')
{
	$SelectRTxt1.=" AND e.RegionRecID=$RegionRecID";
}

if($TerritoryRecID!='')
{
	$SelectRTxt1.=" AND e.TerritoryRecID=$TerritoryRecID";
}

if($RegionTerritoryHQRecID!='')
{
	$SelectRTxt1.=" AND e.RegionTerritoryHQRecID=$RegionTerritoryHQRecID";
}

if($Status=='Active')
{
	$SelectRTxt1.=" AND e.Active=1";
}

if($EmployeeCode!='')
{
	$SelectRTxt1.=" AND e.EmployeeCode LIKE '%$EmployeeCode%'";
}

if($EmployeeName!='')
{
	$SelectRTxt1.=" AND e.EmployeeName LIKE '%$EmployeeName%'";
}


$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$totalData 		= count($SelectCusQryDS);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/

if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  ( r.RegionName LIKE '%".$requestData['search']['value']."%' OR rt.TerritoryName LIKE '".$requestData['search']['value']."%' OR rthq.RegionTerritoryHQName LIKE '%".$requestData['search']['value']."%' OR e.EmployeeCode LIKE '%".$requestData['search']['value']."%' OR e.EmployeeName LIKE '%".$requestData['search']['value']."%' OR e.Username LIKE '%".$requestData['search']['value']."%' OR d.Designation LIKE '%".$requestData['search']['value']."%')";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records

$SelectRTxt1.=" ORDER BY RegionName,TerritoryName,RegionTerritoryHQName,EmployeeCode  LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


$data = array();
foreach($SelectCusQryDS as $row)
 {  
 	$ERecID 			= $row['ERecID'];
 	// preparing an array
	$nestedData			= array(); 
	
	$nestedData[]		= $row['RegionName'];
	$nestedData[]		= $row['TerritoryName'];
	$nestedData[]		= $row['RegionTerritoryHQName'];
	$nestedData[]		= $row['EmployeeCode'];
	$nestedData[]		= $row['EmployeeName'];
	$nestedData[]		= $row['Username'];
	$nestedData[]		= $row['Designation'];
	
	$ButtonVal = '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify" onclick="location.href=\'EmployeeNew.php?EmployeeRecID='.$ERecID.'&Edit=1\'"><i class="fa fa-pencil"></i></button>';
	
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