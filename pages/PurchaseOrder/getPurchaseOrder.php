<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');
$EditPostedPORight=$EditPostedPOAccess;
// storing  request (ie, get/post) global array to a variable  
$requestData			= $_REQUEST; // mandatory
$testdaterange 			= trim($_POST['daterange']);
$RegionRecID 			= trim($_POST['RegionRecID']);
$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
$RegionTerritoryHQRecID	= trim($_POST['RegionTerritoryHQRecID']);
$EmployeeRecID			= trim($_POST['EmployeeRecID']);
$LogInDesignationRecID	= trim($_POST['LogInDesignationRecID']);

$RegionApplicable		= trim($_POST['RegionApplicable']);
$TerritoryApplicable	= trim($_POST['TerritoryApplicable']);
$HeadquarterApplicable	= trim($_POST['HeadquarterApplicable']);

$CompanyRecID			= trim($_POST['CompanyRecID']);

if($RegionApplicable==0 && $TerritoryApplicable==0 && $HeadquarterApplicable==0)
{
	$RTH=1;
}
else
{
	$RTH=0;
}

/*
$testdaterange			= '25/01/2019 - 25/01/2019';
$RegionRecID 			= '';
$TerritoryRecID 		= '';
$RegionTerritoryHQRecID	= '';
$EmployeeRecID				= '';
$LogInDesignationRecID				= '';

*/
$TestDateRangeArr	= explode('-',$testdaterange);

	$TestDateRangeArr[0]	= str_replace('/','-',$TestDateRangeArr[0]);
	$TestDateRangeArr[1]	= str_replace('/','-',$TestDateRangeArr[1]);
	
	$FromDate			= date('Y-m-d',strtotime($TestDateRangeArr[0])); 
	$ToDate				= date('Y-m-d',strtotime($TestDateRangeArr[1]));
	


$columns = array( 
// datatable column index  => database column name
	0 => 'TrsDate', 
	1 => 'TrsNo',
	2 => 'Region',
	3 => 'Territory',
	4 => 'Headquarter',
	5 => 'Company',
	6 => 'SalesOfficer',
	7 => 'Distributor',
	8 => 'Customer',
	

);

// getting total number records without any search

$SelectRTxt1 = "SELECT poh.RecID as PORecID,poh.TrsDate,poh.TrsYearRef,poh.TrsNo,R.RegionName,rt.TerritoryName,rthq.RegionTerritoryHQName,
						e.EmployeeName,d.DistributorName,c.CustomerName,poh.Post,poh.CreatedByRecID,poh.Submit,co.CompanyName,poh.UploadDocPath
						FROM purchaseorderheader poh
						LEFT JOIN distributor d ON d.RecID=poh.DistributorRecID
						LEFT JOIN region R ON R.RecID=poh.RegionRecID
						LEFT JOIN region_territory rt ON rt.RecID=poh.TerritoryRecID
						LEFT JOIN region_territory_hq rthq ON rthq.RecID=poh.HQRecID
                        LEFT JOIN employee e ON poh.EmployeeRecID=e.RecID
						LEFT JOIN customer c ON poh.CustomerRecID=c.RecID
						LEFT JOIN company_unit co ON co.RecID=poh.CompanyRecID
						WHERE poh.RecID!=-1 ";

	if($EmployeeRecID!='' && ($LogInDesignationRecID==3 && $LogInDesignationRecID==7 && $LogInDesignationRecID==8 && $LogInDesignationRecID==9))
	{
		$SelectRTxt1.=" AND poh.CreatedByRecID=$EmployeeRecID "; //poh.EmployeeRecID
	}
	/*if($RTH!=1)
	{
		$SelectRTxt1.=" AND poh.CreatedByRecID=$EmployeeRecID "; //poh.EmployeeRecID
	}*/
	if($CompanyRecID!='')
	{
		$SelectRTxt1.=" AND poh.CompanyRecID=$CompanyRecID ";
	}
	if($testdaterange!='')
	{
		$SelectRTxt1.=" AND poh.TrsDate Between '$FromDate' AND '$ToDate' ";
	}

	if($RegionRecID!='')
	{
		$SelectRTxt1.=" AND poh.RegionRecID=$RegionRecID ";
	}
	
	if($TerritoryRecID!='')
	{
		$SelectRTxt1.=" AND poh.TerritoryRecID=$TerritoryRecID ";
	}
	
	if($RegionTerritoryHQRecID!='')
	{
		$SelectRTxt1.=" AND poh.HQRecID=$RegionTerritoryHQRecID ";
	}
	


$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$totalData 		= count($SelectCusQryDS);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/

if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  ( R.RegionName LIKE '%".$requestData['search']['value']."%' OR rt.TerritoryName LIKE '".$requestData['search']['value']."%' OR rthq.RegionTerritoryHQName LIKE '".$requestData['search']['value']."%' OR co.CompanyName LIKE '%".$requestData['search']['value']."%' OR d.DistributorName LIKE '%".$requestData['search']['value']."%' OR c.CustomerName LIKE '".$requestData['search']['value']."%')";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records


$SelectRTxt1.=" ORDER BY poh.TrsDate DESC,poh.TrsNo,d.DistributorName LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


$data = array();
$TotalAmount=0;
foreach($SelectCusQryDS as $row)
 {  
 	$PORecID 			= $row['PORecID'];
	$TrsDate	 		= $row['TrsDate'];
	$TrsYearRef			= $row['TrsYearRef'];
	$TrsNox				= $row['TrsNo'];
	$CreatedByRecID		= $row['CreatedByRecID'];
	
	$TrsNo	=$TrsYearRef.'/'.$TrsNox;
	$Post			= $row['Post'];
	$Submit			= $row['Submit'];
    
    $UploadDocPath     = trim($row['UploadDocPath']);
	
	$SelectTotalAmountTxt = "SELECT SUM(Amount) AS TotalAmount
							FROM purchaseorderchild poh
							WHERE poh.POHeaderRecID=$PORecID ";
	$SelectTotalAmountQry	= $pdo->prepare($SelectTotalAmountTxt);
	$SelectTotalAmountQry->execute();
	$SelectTotalAmountQryDS	= $SelectTotalAmountQry->fetchAll();
	foreach($SelectTotalAmountQryDS as $row1)
 	{
		$TotalAmount			= $row1['TotalAmount'];
	}  
	
	//$UserRecID	 		= $row['UserRecID'];
	
	if($TrsDate=='0000-00-00')
	{
	$TrsDate='';
	}
	else
	{
	$TrsDate=convertdateto($TrsDate);
	}
	
 	// preparing an array
	$nestedData			= array(); 
	
	$nestedData[]		= $TrsDate;
	$nestedData[]		= $TrsNo;
	$nestedData[]		= $row['RegionName'];
	$nestedData[]		= $row['TerritoryName'];
	$nestedData[]		= $row['RegionTerritoryHQName'];
	$nestedData[]		= $row['CompanyName'];
	$nestedData[]		= $row['EmployeeName'];
	$nestedData[]		= $row['DistributorName'];
	$nestedData[]		= $row['CustomerName'];
	$nestedData[]		= $TotalAmount;

    
	
	$ButtonVal = '';
	
	/*if($CreatedByRecID!=$EmployeeRecID)
	{
		if(($EditPostedPORight==1))
		{
		$ButtonVal.= '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify"  onclick="location.href=\'PurchaseOrderNewEdit.php?PurchaseOrderRecID='.$PORecID.'&Edit=1&BtnType=Edit\'"><i class="fa fa-pencil"></i></button> &nbsp;';
		}
		else
		{
		$ButtonVal.= '<button type="button" class="btn btn-outline-warning btn-sm" title="View"  onclick="location.href=\'PurchaseOrderNewEdit.php?PurchaseOrderRecID='.$PORecID.'&Edit=2&BtnType=View\'"><i class="fa fa-eye"></i></button> &nbsp;';
		}
	}
	else
	{
		if(($Post==0 || $EditPostedPORight==1)) //&& ($LogInDesignationRecID!=1 && $LogInDesignationRecID!=2 && $LogInDesignationRecID!=6)
		// $LogInDesignationRecID!=5 &&
		{ 
			$ButtonVal.= '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify"  onclick="location.href=\'PurchaseOrderNewEdit.php?PurchaseOrderRecID='.$PORecID.'&Edit=1&BtnType=Edit\'"><i class="fa fa-pencil"></i></button> &nbsp;';
			
		}
		else
		{
		$ButtonVal.= '<button type="button" class="btn btn-outline-warning btn-sm" title="View"  onclick="location.href=\'PurchaseOrderNewEdit.php?PurchaseOrderRecID='.$PORecID.'&Edit=2&BtnType=View\'"><i class="fa fa-eye"></i></button> &nbsp;';
		
		
		}
	}*/
	
	/*if($CreatedByRecID!=$EmployeeRecID)
	{
		if(($EditPostedPORight==1))
		{
		$ButtonVal.= '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify"  onclick="location.href=\'PurchaseOrderNewEdit.php?PurchaseOrderRecID='.$PORecID.'&Edit=1&BtnType=Edit\'"><i class="fa fa-pencil"></i></button> &nbsp;';
		}
		else
		{
		$ButtonVal.= '<button type="button" class="btn btn-outline-warning btn-sm" title="View"  onclick="location.href=\'PurchaseOrderNewEdit.php?PurchaseOrderRecID='.$PORecID.'&Edit=2&BtnType=View\'"><i class="fa fa-eye"></i></button> &nbsp;';
		
			
	
		
		}
	}
	else
	{
		if(($Post==0 || $EditPostedPORight==1)) //&& ($LogInDesignationRecID!=1 && $LogInDesignationRecID!=2 && $LogInDesignationRecID!=6)
		// $LogInDesignationRecID!=5 &&
		{ 
			$ButtonVal.= '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify"  onclick="location.href=\'PurchaseOrderNewEdit.php?PurchaseOrderRecID='.$PORecID.'&Edit=1&BtnType=Edit\'"><i class="fa fa-pencil"></i></button> &nbsp;';
			
		}
		else
		{
		$ButtonVal.= '<button type="button" class="btn btn-outline-warning btn-sm" title="View"  onclick="location.href=\'PurchaseOrderNewEdit.php?PurchaseOrderRecID='.$PORecID.'&Edit=2&BtnType=View\'"><i class="fa fa-eye"></i></button> &nbsp;';
		
		
		}
	}*/
	
	
	
	/*********************************/
	if($Submit!=1 || $EditPostedPORight==1)
			{
			$ButtonVal.= '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify"  onclick="location.href=\'PurchaseOrderNewEdit.php?PurchaseOrderRecID='.$PORecID.'&Edit=1&BtnType=Edit&PrevPORecID=&vmode=\'"><i class="fa fa-pencil"></i></button>';
			$ButtonVal.= '&nbsp;&nbsp';
			}
			
			if($Post==1 && $EditPostedPORight!=1) //&& $LogInDesignationRecID!=5
			{
			$ButtonVal.= '<button type="button" class="btn btn-outline-warning btn-sm" title="View"  onclick="location.href=\'PurchaseOrderNewEdit.php?PurchaseOrderRecID='.$PORecID.'&Edit=2&BtnType=View&PrevPORecID=&vmode=\'"><i class="fa fa-eye"></i></button>';
			$ButtonVal.= '&nbsp;&nbsp';
			}
			
			if($Submit==1 && $LogInDesignationRecID!=5  && $Post==0) //
			{
			$ButtonVal.= '<button type="button" class="btn btn-outline-warning btn-sm" title="View"  onclick="location.href=\'PurchaseOrderNewEdit.php?PurchaseOrderRecID='.$PORecID.'&Edit=2&BtnType=View&PrevPORecID=&vmode=\'"><i class="fa fa-eye"></i></button>';
			$ButtonVal.= '&nbsp;&nbsp';
			}
			
			if(($LogInDesignationRecID!=1 && $LogInDesignationRecID!=2 && $LogInDesignationRecID!=6 && $LogInDesignationRecID!=5) && $Submit!=1) 
			{ 
				
				$ButtonVal.= '<button type="button" class="btn btn-outline-danger btn-sm" title="Submit" onclick="SubmitPO('.$PORecID.',1)" ><i class="fa fa-share"></i></button>';
				$ButtonVal.= '&nbsp;&nbsp';
			}
			
			
			
			if(($LogInDesignationRecID==5 )) 
			{ 
				if($Submit==1 && $Post!=1)
				{
						if($EditPostedPORight!=1)
						{
						$ButtonVal.= '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify"  onclick="location.href=\'PurchaseOrderNewEdit.php?PurchaseOrderRecID='.$PORecID.'&Edit=1&BtnType=Edit&PrevPORecID=&vmode=\'"><i class="fa fa-pencil"></i></button>';
						}
					$ButtonVal.= '&nbsp;&nbsp';
					$ButtonVal.= '<button type="button" class="btn btn-outline-danger btn-sm" title="Unsubmit" onclick="SubmitPO('.$PORecID.',2)" ><i class="fa fa-unlock"></i></button>';
				}
				
				
				if($Post==0 && $Submit==1)
				{
					$ButtonVal.= '&nbsp;&nbsp';
					$ButtonVal.= '<button type="button" class="btn btn-outline-danger btn-sm" title="Post"  onclick="SubmitPO('.$PORecID.',3)"><i class="fa fa-lock"></i></button>';
				}
				
				if($Post==1 && $EditPostedPORight!=1)
				{
					$ButtonVal.= '<button type="button" class="btn btn-outline-warning btn-sm" title="View"  onclick="location.href=\'PurchaseOrderNewEdit.php?PurchaseOrderRecID='.$PORecID.'&Edit=2&BtnType=View&PrevPORecID=&vmode=\'"><i class="fa fa-eye"></i></button>';
					$ButtonVal.= '&nbsp;&nbsp';
				}
                
                if($UploadDocPath!='' && $UploadDocPath!=NULL)
                {
                	
                    $ButtonVal.='<a class="btn btn-outline-success btn-sm" title="PO Document Download" href="'.'../../'.$UploadDocPath.'" download="PO_Doc"><i class="fa fa-file"></i></a>';
                }
			}
	
	
	
	
	if($Post==1)
	{
	$ButtonVal.= '<button type="button" class="btn btn-outline-warning btn-sm" title="PO Download"  onclick="PODownload('.$PORecID.')"><i class="fa fa-download"></i></button>';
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