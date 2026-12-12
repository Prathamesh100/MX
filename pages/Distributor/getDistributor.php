<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');

// storing  request (ie, get/post) global array to a variable  
$requestData		= $_REQUEST; // mandatory
$RegionRecID 		= trim($_POST['RegionRecID']);
$TerritoryRecID 	= trim($_POST['TerritoryRecID']);
$HeadquarterRecID	= trim($_POST['HeadquarterRecID']);
$DistributorName	= trim($_POST['DistributorName']);
$Active				= trim($_POST['Active']);



$columns = array( 
// datatable column index  => database column name
	0 => 'RegionName', 
	1 => 'TerritoryName',
	2 => 'RegionTerritoryHQName',
	3 => 'DistributorCode',
	4 => 'DistributorName',
	5 => 'Active',
);

// getting total number records without any search
/*
$SelectRTxt1 = "SELECT DISTINCT d.RecID AS DRecID,DistributorCode,DistributorName,d.RegionRecID,d.TerritoryRecID,Active,
						RegionName,TerritoryName,RegionTerritoryHQName
						FROM distributor d
						LEFT JOIN distributor_ch ch ON ch.DistributorRecID=d.RecID
						LEFT JOIN region r ON r.RecID=ch.RegionRecID
						LEFT JOIN region_territory rt ON rt.RecID=ch.TerritoryRecID
						LEFT JOIN region_territory_hq hq ON hq.RecID=ch.HeadquarterRecID
						WHERE d.RecID!=-1 ";
*/					

$SelectRTxt1 = "SELECT DISTINCT d.RecID AS DRecID,DistributorCode,DistributorName,d.RegionRecID,d.TerritoryRecID,Active
		FROM distributor d 
		WHERE 1  ";
if($RegionRecID!='' || $TerritoryRecID!='' || $HeadquarterRecID!='')
{		
	
		$SelectRTxt1.=	" AND d.RecID IN (SELECT DistributorRecID from distributor_ch ch 
		LEFT JOIN region r ON r.RecID=ch.RegionRecID
		LEFT JOIN region_territory rt ON rt.RecID=ch.TerritoryRecID
		LEFT JOIN region_territory_hq hq ON hq.RecID=ch.HeadquarterRecID
		WHERE ch.RecID!=-1 ";
}

if($RegionRecID!='')
{
	$SelectRTxt1.=" AND ch.RegionRecID=$RegionRecID ";
}

if($TerritoryRecID!='')
{
	$SelectRTxt1.=" AND ch.TerritoryRecID=$TerritoryRecID ";
}

if($HeadquarterRecID!='')
{
	$SelectRTxt1.=" AND ch.HeadquarterRecID=$HeadquarterRecID ";
}
if($RegionRecID!='' || $TerritoryRecID!='' || $HeadquarterRecID!='')
{
$SelectRTxt1.=" )";
}
if($DistributorName!='')
{
	$SelectRTxt1.=" AND d.DistributorName LIKE '%$DistributorName%' ";
}

if($Active==1)
{
	$SelectRTxt1.=" AND d.Active=$Active ";
}

//echo $SelectRTxt1;
$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$totalData 		= count($SelectCusQryDS);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/

if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  ( d.DistributorCode LIKE '%".$requestData['search']['value']."%' OR d.DistributorName LIKE '%".$requestData['search']['value']."%')";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records

$SelectRTxt1.=" ORDER BY DistributorCode LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


$data = array();
foreach($SelectCusQryDS as $row)
 {  
 	$DRecID 			= $row['DRecID'];
	
 	// preparing an array
	$nestedData			= array(); 
	
//	$nestedData[]		= $row['RegionName'];
	//$nestedData[]		= $row['TerritoryName'];
	//$nestedData[]		= $row['RegionTerritoryHQName'];
	$nestedData[]		= $row['DistributorCode'];
	$nestedData[]		= $row['DistributorName'];
				
					
	if($row['Active']==1)
	{
		$VActiveVal = 'Active';
	}
	else
	{
		$VActiveVal = 'Deactive';
	}
	
	$nestedData[]		= $VActiveVal;
	
	$ButtonVal = '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify" onclick="location.href=\'DistributorNew.php?DistributorRecID='.$DRecID.'&Edit=1\'"><i class="fa fa-pencil"></i></button>';
	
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