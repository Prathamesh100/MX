<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');

// storing  request (ie, get/post) global array to a variable  
$requestData		= $_REQUEST; // mandatory
$ProductCode		= trim($_POST['ProductCode']);
$ProductName		= trim($_POST['ProductName']);
$ProductSegmentRecID= trim($_POST['ProductSegmentRecID']);




$columns = array( 
// datatable column index  => database column name
	0 => 'CompanyName', 
	1 => 'ProductCode',
	2 => 'ProductName',
	3 => 'Rate',
);

// getting total number records without any search

$SelectRTxt1 = "SELECT p.RecID AS PRecID,ProductCode,ProductName,ProductSegment,PackSize,Active,psz.UnitSize,U.Abbrevation
				FROM product p
				LEFT JOIN product_packsize_ch ch ON p.RecID=ch.ProductRecID    
				LEFT JOIN productsegment ps ON ps.RecID=p.ProductSegmentRecID
				LEFT JOIN pack_size psz ON psz.RecID=ch.PackSizeRecID
				LEFT JOIN uom U ON U.RecID=psz.UOMRecID
				WHERE 1=1 ";
					

if($ProductSegmentRecID!='')
{
	$SelectRTxt1.=" AND p.ProductSegmentRecID=$ProductSegmentRecID ";
}

if($ProductCode!='')
{
	$SelectRTxt1.=" AND (ch.ProductCode LIKE '%$ProductCode%' OR ch.AliasProductCode LIKE '%$ProductCode%') ";
}

if($ProductName!='')
{
	$SelectRTxt1.=" AND p.ProductName LIKE '%$ProductName%' ";
}

	//$SelectRTxt1.=" LIMIT (21,10) ";
$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$totalData 		= count($SelectCusQryDS);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/

if(!empty($requestData['search']['value'])) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  (  ps.ProductSegment LIKE '%".$requestData['search']['value']."%' OR ch.ProductCode LIKE '%".$requestData['search']['value']."%' OR p.ProductName LIKE '%".$requestData['search']['value']."%' OR psz.PackSize LIKE '%".$requestData['search']['value']."%')";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records

$SelectRTxt1.=" ORDER BY ProductCode,ProductName  LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


$data = array();
foreach($SelectCusQryDS as $row)
 {  
 	$PRecID 			= $row['PRecID'];
	
	$PackSize 			= $row['PackSize'];
	$UnitSize 			= $row['UnitSize'];
	$UnitOfMeasure 			= $row['Abbrevation'];
	
 	// preparing an array
	$nestedData			= array(); 
	
	$Active = $row['Active'];
	if($Active==1)
	{
	$Active='YES';
	}
	else
	{
	$Active='NO';
	}
	
	$x='';	
	if($PackSize>1 && $UnitSize>1)
	{ 
	$x= $UnitSize.' X '.$PackSize.' '.$UnitOfMeasure; 
	}
	if($PackSize==1 && $UnitSize>1)
	{
	$x= $UnitSize.' '.$UnitOfMeasure;
	}
	if($PackSize>1 && $UnitSize==1)
	{
	$x=$PackSize.' '.$UnitOfMeasure;
	}
	if($PackSize==1 && $UnitSize==1)
	{
	$x='1 '.$UnitOfMeasure;
	}

	$nestedData[]		= $row['ProductCode'];
	$nestedData[]		= $row['ProductName'];
	$nestedData[]		= $x;
	$nestedData[]		= $row['ProductSegment'];
	
	$nestedData[]		= $Active;
	
	$ButtonVal = '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify" onclick="location.href=\'ProductNew.php?ProductRecID='.$PRecID.'&Edit=1\'"><i class="fa fa-pencil"></i></button>';
	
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