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
//$RegionRecID 			= trim($_POST['RegionRecID']);
//$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
//$RegionTerritoryHQRecID	= trim($_POST['RegionTerritoryHQRecID']);
$DistributorRecID		= trim($_POST['DistributorRecID']);
$InvoiceNo				= trim($_POST['InvoiceNo']);
$ProductCode			= trim($_POST['ProductCode']);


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
$TestDateRangeArr	= explode('-',$testdaterange);

	$TestDateRangeArr[0]	= str_replace('/','-',$TestDateRangeArr[0]);
	$TestDateRangeArr[1]	= str_replace('/','-',$TestDateRangeArr[1]);
	
	$FromDate			= date('Y-m-d',strtotime($TestDateRangeArr[0])); 
	$ToDate				= date('Y-m-d',strtotime($TestDateRangeArr[1]));
	


$columns = array( 
// datatable column index  => database column name
	0 => 'Month', 
	1 => 'InvoiceNo',
	2 => 'InvoiceDate',
	3 => 'DistributorCode',
	4 => 'DistributorName',
	5 => 'ProductCode',
	6 => 'Quantity',
	7 => 'Rate',
	8 => 'TotalAmount',
    9 => 'Category',
    10 => 'EmployeeCode',

);

$TruncateDelTempTbl = "DELETE FROM primary_sale_del_temp where UserRecID=:LoggedInUser";
$SelectTruncateDelTempTbQry	= $pdo->prepare($TruncateDelTempTbl);
$SelectTruncateDelTempTbQry->bindValue('LoggedInUser',$LoggedInUser);
$SelectTruncateDelTempTbQry->execute();
// getting total number records without any search

$SelectRTxt1 = "SELECT fym.MonthName,ps.MonthRecID,ps.RecID AS PSRecID,InvoiceNo,InvoiceDate,d.DistributorCode,d.DistributorName,ppch.ProductCode,ppch.AliasProductCode,
						ps.Quantity,ps.Rate,ps.TotalAmount,ps.UserRecID,ps.QuantitySold,fy.FinYear,ps.Category,p.ProductName,ps.DistributorRecID,(ps.Quantity-ps.QuantitySold) AS PendingQty,ps.MfgDate,ps.ExpiryDate
						FROM primarysale ps
						LEFT JOIN fin_year_month fym ON fym.RecID=ps.MonthRecID
						LEFT JOIN fin_year fy ON fy.RecID=fym.FinYearRecID
						LEFT JOIN distributor d ON d.RecID=ps.DistributorRecID
						LEFT JOIN product_packsize_ch ppch ON ppch.RecID=ps.ProductPackSizeRecID
						LEFT JOIN product p ON p.RecID=ppch.ProductRecID
						LEFT JOIN region R ON R.RecID=ps.RegionRecID
						LEFT JOIN region_territory rt ON rt.RecID=ps.TerritoryRecID
						LEFT JOIN region_territory_hq rthq ON rthq.RecID=ps.HQRecID
                        LEFT JOIN employee e ON ps.EmployeeRecID=e.RecID
						WHERE ps.RecID!=-1 AND (ps.Quantity-ps.QuantitySold) >=0";

	

	if($testdaterange!='')
	{
		$SelectRTxt1.=" AND ps.InvoiceDate Between '$FromDate' AND '$ToDate' ";
	}

	/*if($RegionRecID!='')
	{
		$SelectRTxt1.=" AND ps.RegionRecID=$RegionRecID";
	}
	
	if($TerritoryRecID!='')
	{
		$SelectRTxt1.=" AND ps.TerritoryRecID=$TerritoryRecID";
	}
	
	if($RegionTerritoryHQRecID!='')
	{
		$SelectRTxt1.=" AND ps.HQRecID=$RegionTerritoryHQRecID";
	}
	*/
	if($DistributorRecID!='')
	{
		$SelectRTxt1.=" AND ps.DistributorRecID='$DistributorRecID'";
	}
	
	if($InvoiceNo!='')
	{
		$SelectRTxt1.=" AND ps.InvoiceNo LIKE '$InvoiceNo%'";
	}
	if($ProductCode!='')
	{
		$SelectRTxt1.=" AND (ppch.ProductCode LIKE '$ProductCode%' OR ppch.AliasProductCode LIKE '$ProductCode%') ";
	}

//echo $SelectRTxt1;

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$totalData 		= count($SelectCusQryDS);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/

if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  ( fym.MonthName LIKE '%".$requestData['search']['value']."%' OR ps.InvoiceNo LIKE '".$requestData['search']['value']."%' OR ps.InvoiceDate LIKE '".$requestData['search']['value']."%' OR d.DistributorCode LIKE '%".$requestData['search']['value']."%' OR d.DistributorName LIKE '".$requestData['search']['value']."%' OR ppch.ProductCode LIKE '%".$requestData['search']['value']."%' OR p.ProductName LIKE '%".$requestData['search']['value']."%' OR ps.Quantity LIKE '%".$requestData['search']['value']."%' 
	OR ps.Rate LIKE '%".$requestData['search']['value']."%' OR ps.TotalAmount LIKE '%".$requestData['search']['value']."%' OR ps.Category LIKE '%".$requestData['search']['value']."%')";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records


$SelectRTxt1.=" ORDER BY fym.RecID DESC ,ps.InvoiceDate DESC, d.DistributorName,ppch.ProductCode LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


$data = array();
foreach($SelectCusQryDS as $row)
 {  
 	$PSRecID 			= $row['PSRecID'];
	$InvoiceDate 		= $row['InvoiceDate'];
	$QuantitySold		= $row['QuantitySold'];
	$PSInvoiceNo		= $row['InvoiceNo'];
	$PSDistributorRecID = $row['DistributorRecID'];
	
	$MfgDateTxt = $row['MfgDate'];
	$ExpiryDateTxt = $row['ExpiryDate'];
	
	$Checktxt = "SELECT COUNT(*) as InvoiceCount FROM retail_sale_ch 
				WHERE InvoiceNo='$PSInvoiceNo' AND DistributorRecID='$PSDistributorRecID' ";
	$CheckQry	= $pdo->prepare($Checktxt);
	$CheckQry->execute();
	$CheckQryDS	= $CheckQry->fetchAll();
	
	foreach($CheckQryDS as $row1)
	{
	$InvoiceCount	= $row1['InvoiceCount'];
	}
	//$InvoiceCount 	= count($CheckQryDS);

							
	$UserRecID	 		= $row['UserRecID'];
	
	if($InvoiceDate=='0000-00-00')
	{
	$InvoiceDate='';
	}
	else
	{
	$InvoiceDate=convertdateto($InvoiceDate);
	}
	
	if($MfgDateTxt=='0000-00-00')
	{
	    $MfgDate='';
	}
	else
	{
	    $MfgDate=convertdateto($row['MfgDate']);  
	}
	
	
	if($ExpiryDateTxt=='0000-00-00')
	{
	    $ExpiryDate='';
	}
	else
	{
	    $ExpiryDate=convertdateto($row['ExpiryDate']);  
	}
	
 	// preparing an array
	$nestedData			= array(); 
	
	$YearMonth= $row['FinYear'].' - '.$row['MonthName'];
	
	$nestedData[]		= $YearMonth;
	$nestedData[]		= $row['InvoiceNo'];
	$nestedData[]		= $InvoiceDate;
	$nestedData[]		= $row['DistributorCode'];
	$nestedData[]		= $row['DistributorName'];
	$nestedData[]		= $row['ProductCode'];
	$nestedData[]		= $row['AliasProductCode'];
	$nestedData[]		= $row['ProductName'];
	$nestedData[]		= $MfgDate;
	$nestedData[]		= $ExpiryDate;
	$nestedData[]		= $row['Quantity'];
    $nestedData[]       = $row['PendingQty'];
	$nestedData[]		= $row['Rate'];
	$nestedData[]		= $row['TotalAmount'];
	$nestedData[]		= $row['Category'];
    
	
	/*$ButtonVal = '<button type="submit"  title="delete" name="PrimarySale['.$PSRecID.'][deletebutton]" id="deletebutton" onclick="return PrimarySaleConfirmBoxMsg('.$PSRecID.');"';
	
	if($InvoiceCount <=0 )
	{
	 $ButtonVal.='  class="btn btn-outline-danger btn-sm" ><i class="fa fa-trash"></i></button>';
	}
	else
	{
	$ButtonVal.=' disabled="disabled" class="btn btn-outline-secondary btn-sm"><i class="fa fa-trash"></i></button>';
	}
    */
    $ButtonVal='<input type="checkbox" name="PrimarySale['.$PSRecID.'][Active]" id="Active'.$PSRecID.'" ';
    if($InvoiceCount <=0 )
	{
    $ButtonVal.=' onClick="return check('.$PSRecID.');" /><label class="control-label-sm" for="Active'.$PSRecID.'"></label>';
    }
    else
    {
        $ButtonVal.=' disabled="disabled" /><label class="control-label-sm" for="Active'.$PSRecID.'"></label>';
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