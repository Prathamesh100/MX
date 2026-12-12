<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');

// storing  request (ie, get/post) global array to a variable  
$requestData			= $_REQUEST; // mandatory
$TargetRecID			= trim($_POST['TargetRecID']);
$FilCustomerRecID		= trim($_POST['FilCustomerRecID']);

$Edit					= trim($_POST['Edit']);
//$LoggedInUser=55;

$CheckLoggedInUserDetails = $pdo->prepare("SELECT EmployeeRecID,DesignationRecID
											FROM user u 
											LEFT JOIN employee e ON e.RecID=u.EmployeeRecID
											WHERE u.RecID=:loggedInUser");
$CheckLoggedInUserDetails->bindValue('loggedInUser',$LoggedInUser);
$CheckLoggedInUserDetails->execute();
$CheckLoggedInUserDetailsDS 	= $CheckLoggedInUserDetails->fetch();
$LogInEmployeeRecID				= $CheckLoggedInUserDetailsDS['EmployeeRecID'];
$LogInDesignationRecID			= $CheckLoggedInUserDetailsDS['DesignationRecID'];



$columns = array( 
// datatable column index  => database column name
	0 => 'DistributorName', 
	1 => 'InvoiceNo',
	2 => 'ProductSegment',
	3 => 'ProductName',
	4 => 'UnitOfMeasure',
	5 => 'Quantity',
	6 => 'NR',
	7 => 'Amount',
);

// getting total number records without any search
$data = array();
$SelectMonthTxt = "SELECT DISTINCT MonthName,RecID FROM fin_year_month WHERE FinYearRecID=2 ";
$SelectMonthQry = $pdo->prepare($SelectMonthTxt);
$SelectMonthQry->execute();
$SelectMonthQryDS = $SelectMonthQry->fetchAll();
$totalData 		= count($SelectMonthQryDS);
$totalFiltered  = $totalData; 
foreach($SelectMonthQryDS as $mprow)
{
	$MonthRecID	= $mprow['RecID'];
	$MonthName	= $mprow['MonthName'];
				
		$SelectRTxt1 = "SELECT tc.RecID as TargetChildRecID,pst.ColumnName,pst.Alias,tc.TargetAmount
								FROM target_child tc 
								LEFT JOIN productsegmenttemp pst ON tc.ProdSegTempRecID=pst.RecID 
								WHERE tc.MonthRecID=$MonthRecID AND tc.TargetHeaderRecID=$TargetRecID AND tc.SORecID=$LoggedInUser "; 


		if($FilCustomerRecID!='')
		{
			$SelectRTxt1.=" AND tc.CustomerRecID='$FilCustomerRecID' ";
			
		}


//echo $SelectRTxt1;

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();



//$totalData 		= count($SelectCusQryDS);
//$totalFiltered  = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/
/*
if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$FilterText=" AND  ( d.DistributorName LIKE '%".$requestData['search']['value']."%' OR rsc.InvoiceNo LIKE '%".$requestData['search']['value']."%' OR ps.ProductSegment LIKE '%".$requestData['search']['value']."%' OR ppc.ProductCode LIKE '%".$requestData['search']['value']."%' OR prim.Quantity LIKE '".$requestData['search']['value']."%' OR p.ProductName LIKE '".$requestData['search']['value']."%' OR uom.UnitOfMeasure LIKE '%".$requestData['search']['value']."%')";  
	
	$SelectRTxt1.=$FilterText;
	$SummQry.=$FilterText;
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$SummQryVa	= $pdo->prepare($SummQry);
$SummQryVa->execute();
$SummQryVaDS		= $SummQryVa->fetch();
$FilterAmountSum 	= $SummQryVaDS['TotalAmount'];

$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records

$SelectRTxt1.=" ORDER BY DistributorName,InvoiceNo,ProductSegment,ProductName,rsc.RecID LIMIT ".$requestData['start'].", ".$requestData['length']." "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$Filteredcount = count($SelectCusQryDS);
*/
// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


	//$data = array();
	$i=1;
	$rwcount = 1;
	$nestedData			= array(); 
		
	$nestedData[]		= $MonthName;
		
	foreach($SelectCusQryDS as $row)
	{ 
		$TargetChildRecID 			= $row['TargetChildRecID'];
		$TargetAmount	 			= $row['TargetAmount'];
		$Alias			 			= $row['Alias'];
		$ColumnName					= $row['ColumnName'];
		
		${'COL'.$i}= $row['Alias'];		
		$i++;
		
			// preparing an array
		
	
		for($j=1;$j<$i;$j++)
		{
		$Amount = $TargetAmount;
		/*$Column ='<input type="text" name="MainChild['.$TargetChildRecID.'][MainAmountVal]" class="form-control input-sm" value="'.$ColumnName.'" style="width:80px;text-align:right" onKeyPress="return onlyNumbersDecimal(event);" readonly=""  />';
*/
		}
		
	$nestedData[]=$Amount;				
	
	$rwcount++;
	}
	
		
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