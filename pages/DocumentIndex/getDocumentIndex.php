<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');

// storing  request (ie, get/post) global array to a variable  
$requestData			= $_REQUEST; // mandatory
$testdaterange 			= trim($_POST['daterange']);
$uploadeddaterange 		= trim($_POST['uploadeddaterange']);
$RegionRecID 			= trim($_POST['RegionRecID']);
$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
$RegionTerritoryHQRecID	= trim($_POST['RegionTerritoryHQRecID']);
$Status					= trim($_POST['Status']);
$Customer				= trim($_POST['Customer']);
$DocumentNo				= trim($_POST['DocumentNo']);
$DocumentTypeRecID		= trim($_POST['DocumentTypeRecID']);
$DocDateRange			= $_POST['DocDateRange'];
$UDRange				= $_POST['UDRange'];
$UserRecID				= $_POST['UserRecID'];

$SelectDocIndexDetailNew	= $pdo->prepare("SELECT d.RecID as DesignationRecID,d.Designation,d.RegionApplicable,d.TerritoryApplicable,
										d.HeadquarterApplicable,r.RegionName,t.TerritoryName,hq.RegionTerritoryHQName,r.RecID AS RegionRecID,
										t.RecID AS TerritoryRecID, hq.RecID AS RegionTerritoryHQRecID,EmployeeName,r.RegionName,e.RecID AS EmployeeRecID
										FROM employee e 
										LEFT JOIN designation d ON d.RecID= e.DesignationRecID
										LEFT JOIN region r ON r.RecID=e.RegionRecID
										LEFT JOIN region_territory t ON t.RecID=e.TerritoryRecID
										LEFT JOIN region_territory_hq hq ON hq.RecID=e.RegionTerritoryHQRecID
										LEFT JOIN user u ON u.EmployeeRecID=e.RecID
										
										WHERE u.RecID=$UserRecID");
$SelectDocIndexDetailNew->execute();
$SelectDocIndexDetailNewDS		= $SelectDocIndexDetailNew->fetch();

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

$TestDateRangeArr	= explode('-',$testdaterange);

	$TestDateRangeArr[0]	= str_replace('/','-',$TestDateRangeArr[0]);
	$TestDateRangeArr[1]	= str_replace('/','-',$TestDateRangeArr[1]);
	
	$FromDate			= date('Y-m-d',strtotime($TestDateRangeArr[0])); 
	$ToDate				= date('Y-m-d',strtotime($TestDateRangeArr[1]));
	

	
	$UploadedDateRangeArr	= explode('-',$uploadeddaterange);

	$UploadedDateRangeArr[0]	= str_replace('/','-',$UploadedDateRangeArr[0]);
	$UploadedDateRangeArr[1]	= str_replace('/','-',$UploadedDateRangeArr[1]);
	
	$UploadedFromDate			= date('Y-m-d',strtotime($UploadedDateRangeArr[0])); 
	$UploadedToDate				= date('Y-m-d',strtotime($UploadedDateRangeArr[1]));


$columns = array( 
// datatable column index  => database column name
	0 => 'DocumentType', 
	1 => 'DocNo',
	2 => 'DocName',
	3 => 'DocDate',
	4 => 'CustomerName',
	5 => 'Active',

);

// getting total number records without any search

$SelectRTxt1 = "SELECT * FROM (SELECT dih.RecID AS DIHRecID,DocumentType,DocNo,DocDate,C.CustomerName,dih.Active,dih.UserRecID,DocName, 
				dih.RegionRecID,dih.UploadDateTime,dih.TerritoryRecID,dih.HQRecID,dih.DocumentTypeRecID,UploadDocPath,
				CASE WHEN dih.Active=1 THEN 'Active'
					 WHEN dih.Active=0 THEN 'Inactive'
					 END AS Status
				
						FROM document_index_header dih
						LEFT JOIN document_type dt ON dt.RecID=dih.DocumentTypeRecID
						LEFT JOIN customer C ON C.RecID=dih.CustomerRecID
						LEFT JOIN region R ON R.RecID=dih.RegionRecID
						LEFT JOIN region_territory rt ON rt.RecID=dih.TerritoryRecID
						LEFT JOIN region_territory_hq rthq ON rthq.RecID=dih.HQRecID
						) AS X  WHERE 1 ";

	

	if($testdaterange!='' && $DocDateRange==1)
	{
		$SelectRTxt1.=" AND X.DocDate Between '$FromDate' AND '$ToDate' ";
	}
	
	if($uploadeddaterange!='' && $UDRange==1)
	{
		$SelectRTxt1.=" AND DATE(X.UploadDateTime) Between '$UploadedFromDate' AND '$UploadedToDate' ";
	}					

	if($RegionRecID>0)
	{
		$SelectRTxt1.=" AND X.RegionRecID=$RegionRecID";
	}
	
	if($TerritoryRecID>0)
	{
		$SelectRTxt1.=" AND X.TerritoryRecID=$TerritoryRecID";
	}
	
	if($RegionTerritoryHQRecID>0)
	{
		$SelectRTxt1.=" AND X.HQRecID=$RegionTerritoryHQRecID";
	}

	if($Status=='Active')
	{
		$SelectRTxt1.=" AND X.Active=1";
	}
	
	if($Status=='InActive')
	{
		$SelectRTxt1.=" AND X.Active=0";
	}
	
	if($Customer!='')
	{
		$SelectRTxt1.=" AND X.CustomerName LIKE '%$Customer%'";
	}
	
	if($DocumentNo!='')
	{
		$SelectRTxt1.=" AND X.DocNo LIKE '%$DocumentNo%'";
	}
	if($DocumentTypeRecID>0)
	{
		$SelectRTxt1.=" AND X.DocumentTypeRecID=$DocumentTypeRecID";
	}
/*	if($RegionRecID>0 ||$TerritoryRecID>0 || $RegionTerritoryHQRecID>0)
	{
	$SelectRTxt1.=" AND X.DocumentTypeRecID IN (SELECT DocumentTypeRecID FROM document_type_designation WHERE DesignationRecID=$vDesignationRecID)";
	}
*/
$SelectRTxt1.=" UNION ALL 
				SELECT * FROM (SELECT dih.RecID AS DIHRecID,DocumentType,DocNo,DocDate,C.CustomerName,dih.Active,dih.UserRecID,DocName, 
				dih.RegionRecID,dih.UploadDateTime,dih.DocumentTypeRecID,dih.TerritoryRecID,dih.HQRecID,UploadDocPath,
				CASE WHEN dih.Active=1 THEN 'Active'
					 WHEN dih.Active=0 THEN 'Inactive'
					 END AS Status
						FROM document_index_header dih
						LEFT JOIN document_type dt ON dt.RecID=dih.DocumentTypeRecID
						LEFT JOIN customer C ON C.RecID=dih.CustomerRecID
						
						) AS Y WHERE Y.RegionRecID=0 AND Y.TerritoryRecID=0 AND Y.HQRecID=0 ";

	

	if($testdaterange!='' && $DocDateRange==1)
	{
		$SelectRTxt1.=" AND Y.DocDate Between '$FromDate' AND '$ToDate' ";
	}
	
	if($uploadeddaterange!='' && $UDRange==1)
	{
		$SelectRTxt1.=" AND DATE(Y.UploadDateTime) Between '$UploadedFromDate' AND '$UploadedToDate' ";
	}					

	if($Status=='Active')
	{
		$SelectRTxt1.=" AND Y.Active=1";
	}
	
	if($Status=='InActive')
	{
		$SelectRTxt1.=" AND Y.Active=0";
	}
	
	if($Customer!='')
	{
		$SelectRTxt1.=" AND Y.CustomerName LIKE '%$Customer%'";
	}
	
	if($DocumentNo!='')
	{
		$SelectRTxt1.=" AND Y.DocNo LIKE '%$DocumentNo%'";
	}
	if($DocumentTypeRecID>0)
	{
		$SelectRTxt1.=" AND Y.DocumentTypeRecID=$DocumentTypeRecID";
	}

//echo $SelectRTxt1;
//exit;
$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$totalData 		= count($SelectCusQryDS);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/

if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  ( Y.DocumentType LIKE :DocumentType OR Y.DocNo LIKE :DocNo OR Y.DocName LIKE :DocName OR Y.DocDate LIKE :DocDate OR Y.CustomerName LIKE :CustName OR Y.Status LIKE :Active)";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
if( !empty($requestData['search']['value']) ) {
$SelectCusQry->bindValue('DocumentType','%'.$requestData['search']['value'].'%');
$SelectCusQry->bindValue('DocNo','%'.$requestData['search']['value'].'%');
$SelectCusQry->bindValue('DocName','%'.$requestData['search']['value'].'%');
$SelectCusQry->bindValue('DocDate','%'.$requestData['search']['value'].'%');
$SelectCusQry->bindValue('CustName','%'.$requestData['search']['value'].'%');
$SelectCusQry->bindValue('Active','%'.$requestData['search']['value'].'%');
}
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records


$SelectRTxt1.=" ORDER BY DocumentType,DocNo LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
if( !empty($requestData['search']['value']) ) {
$SelectCusQry->bindValue('DocumentType','%'.$requestData['search']['value'].'%');
$SelectCusQry->bindValue('DocNo','%'.$requestData['search']['value'].'%');
$SelectCusQry->bindValue('DocName','%'.$requestData['search']['value'].'%');
$SelectCusQry->bindValue('DocDate','%'.$requestData['search']['value'].'%');
$SelectCusQry->bindValue('CustName','%'.$requestData['search']['value'].'%');
$SelectCusQry->bindValue('Active','%'.$requestData['search']['value'].'%');
}
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


$data = array();
foreach($SelectCusQryDS as $row)
 {  
 	$DIHRecID 			= $row['DIHRecID'];
	$DocDate 			= $row['DocDate'];
	$UploadDocPath		= $row['UploadDocPath'];
	
	$UserRecID	 		= $row['UserRecID'];
	
	if($DocDate=='0000-00-00')
	{
	$DocDate='';
	}
	else
	{
	$DocDate=convertdateto($DocDate);
	}
	
 	// preparing an array
	$nestedData			= array(); 
	
	$nestedData[]		= $row['DocumentType'];
	$nestedData[]		= $row['DocNo'];
	$nestedData[]		= $row['DocName'];
	$nestedData[]		= $DocDate;
	$nestedData[]		= $row['CustomerName'];
	$nestedData[]		= $row['Status'];

	if($UserRecID==$LoggedInUser)
	{
	$ButtonVal = '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify" onclick="location.href=\'DocumentIndexNew.php?DocumentIndexRecID='.$DIHRecID.'&Edit=1\'"><i class="fa fa-pencil"></i></button> &nbsp;';
	}
	else
	{
	$ButtonVal = '<button type="button" class="btn btn-outline-warning btn-sm" title="View" onclick="location.href=\'DocumentIndexNew.php?DocumentIndexRecID='.$DIHRecID.'&Edit=2\'"><i class="fa fa-eye"></i></button> &nbsp;';
	}
	
	$ButtonVal.='<a class="btn btn-outline-success btn-sm" title="Download" href="'.'../../'.$UploadDocPath.'" download="Doc"><i class="fa fa-download"></i></a>';
	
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