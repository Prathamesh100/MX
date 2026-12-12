<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');

// storing  request (ie, get/post) global array to a variable  
$requestData			= $_REQUEST; // mandatory
$RegionRecID			= $_POST['RegionRecID'];
$TerritoryRecID			= $_POST['TerritoryRecID'];
$RegionTerritoryHQRecID	= $_POST['RegionTerritoryHQRecID'];
$CustomerName			= $_POST['CustomerName'];
$CustomerSegmentRecID	= $_POST['CustomerSegmentRecID'];
$Status					= trim($_POST['Status']);


$columns = array( 
// datatable column index  => database column name
	0 => 'RegionName', 
	1 => 'TerritoryName',
	2 => 'RegionTerritoryHQName',
	3 => 'CustomerName',
	4 => 'CustomerSegment',
);

// getting total number records without any search

$SelectRTxt1 = "SELECT c.RecID AS CRecID,CustomerName,Active,RegionName,TerritoryName,RegionTerritoryHQName,cs.CustomerSegment,css.CustomerSubSegmentName
						FROM customer c
						LEFT JOIN region r ON r.RecID=c.RegionRecID
						LEFT JOIN region_territory rt ON rt.RecID=c.TerritoryRecID
						LEFT JOIN region_territory_hq rthq ON rthq.RecID=c.RegionTerritoryHQRecID
						LEFT JOIN customer_segment cs ON cs.RecID=c.CustomerSegmentRecID
						LEFT JOIN customer_sub_segment css ON css.RecID=c.CustomerSubSegmentRecID
						WHERE c.RecID!=-1";
					

if($RegionRecID!='')
{
	$SelectRTxt1.=" AND c.RegionRecID=$RegionRecID";
}

if($TerritoryRecID!='')
{
	$SelectRTxt1.=" AND c.TerritoryRecID=$TerritoryRecID";
}

if($RegionTerritoryHQRecID!='')
{
	$SelectRTxt1.=" AND c.RegionTerritoryHQRecID=$RegionTerritoryHQRecID";
}
if($CustomerSegmentRecID!='')
{
	$SelectRTxt1.=" AND c.CustomerSegmentRecID=$CustomerSegmentRecID";
}
if($CustomerName!='')
{
	$SelectRTxt1.=" AND c.CustomerName LIKE '$CustomerName%'";
}

if($Status=='Active')
{
	$SelectRTxt1.=" AND c.Active=1";
}

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$totalData 		= count($SelectCusQryDS);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/

if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  ( r.RegionName LIKE '%".$requestData['search']['value']."%' OR rt.TerritoryName LIKE '".$requestData['search']['value']."%' OR rthq.RegionTerritoryHQName LIKE '%".$requestData['search']['value']."%' OR cs.CustomerSegment LIKE '".$requestData['search']['value']."%' OR c.CustomerName LIKE '%".$requestData['search']['value']."%')";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 		= count($SelectCusQryDS); // total number of filtered records

$SelectRTxt1.=" ORDER BY RegionName,TerritoryName,RegionTerritoryHQName,CustomerName  LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


$data = array();
foreach($SelectCusQryDS as $row)
 {  
 	$CRecID 			= $row['CRecID'];
 	// preparing an array
	$nestedData			= array(); 
	
	$nestedData[]		= $row['RegionName'];
	$nestedData[]		= $row['TerritoryName'];
	$nestedData[]		= $row['RegionTerritoryHQName'];
	$nestedData[]		= $row['CustomerName'];
	$nestedData[]		= $row['CustomerSegment'];
	$nestedData[]		= $row['CustomerSubSegmentName'];
	
	$ButtonVal = '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify" onclick="location.href=\'CustomerNew.php?CustomerRecID='.$CRecID.'&Edit=1\'"><i class="fa fa-pencil"></i></button>';
	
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
