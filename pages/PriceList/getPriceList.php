<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');

// storing  request (ie, get/post) global array to a variable  
$requestData		= $_REQUEST; // mandatory





$columns = array( 
// datatable column index  => database column name
	0 => 'TrsDate', 
	1 => 'TrsNo',
	2 => 'PriceListName',

);

// getting total number records without any search

$SelectRTxt1 = "SELECT RecID AS PLRecID,TrsYearRef,TrsNo,TrsDate,PriceListName,Post
						FROM price_list_header 
						WHERE RecID!=-1";
					


	//$SelectRTxt1.=" LIMIT (21,10) ";
$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$totalData 		= count($SelectCusQryDS);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/

if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  (  TrsDate LIKE '%".$requestData['search']['value']."%' OR PriceListName LIKE '%".$requestData['search']['value']."%')";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records

$SelectRTxt1.=" ORDER BY TrsDate DESC,TrsYearRef   LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


$data = array();
foreach($SelectCusQryDS as $row)
 {  
 	$PLRecID 			= $row['PLRecID'];
	$nestedData			      = array(); 


	$nestedData[]		= convertdateto($row['TrsDate']);
	$nestedData[]		= $row['TrsYearRef'].'/'.$row['TrsNo'];
	$nestedData[]		= $row['PriceListName'];
	
	$Post=$row['Post'];
	
	if($Post==0)
	{	
	$ButtonVal = '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify" onclick="location.href=\'PriceListNew.php?PriceListRecID='.$PLRecID.'&Edit=1\'"><i class="fa fa-pencil"></i></button>';
	}
	else
	{
	$ButtonVal = '<button type="button" class="btn btn-outline-warning btn-sm" title="view" onclick="location.href=\'PriceListNew.php?PriceListRecID='.$PLRecID.'&Edit=2\'"><i class="fa fa-eye"></i></button>';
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