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
$RegionRecID 			= trim($_POST['RegionRecID']);
/**/$TerritoryRecID 		= trim($_POST['TerritoryRecID']);
$RegionTerritoryHQRecID	= trim($_POST['RegionTerritoryHQRecID']);/**/
$EmployeeRecID			= trim($_POST['FilEmployeeRecID']);
$LogInDesignationRecID	= trim($_POST['LogInDesignationRecID']);

$RegionApplicable		= trim($_POST['RegionApplicable']);
$TerritoryApplicable	= trim($_POST['TerritoryApplicable']);
$HeadquarterApplicable	= trim($_POST['HeadquarterApplicable']);

$DRTypeRecID			= trim($_POST['DRTypeRecID']);

if($RegionApplicable==0 && $TerritoryApplicable==0 && $HeadquarterApplicable==0)
{
	$RTH=1;
}
else
{
	$RTH=0;
}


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
    3 => 'Region',
    4 => 'Region',
	5 => 'DailyReportDate',
	6 => 'Duration',
    7 => 'DRType',
    8 => 'CallType',
    9 => 'Employee',
	

);

// getting total number records without any search


$SelectRTxt1 = "SELECT * FROM view_dr_hd WHERE DRHeaderRecID!=-1";

	if($EmployeeRecID!='' )
	{
		$SelectRTxt1.=" AND EmployeeRecID=$EmployeeRecID "; //poh.EmployeeRecID
	}
	
	if($testdaterange!='')
	{
		$SelectRTxt1.=" AND DailyReportDate Between '$FromDate' AND '$ToDate' ";
	}

	if($RegionRecID!='')
	{
		$SelectRTxt1.=" AND RegionRecID=$RegionRecID ";
	}
	
	/**/if($TerritoryRecID!='')
	{
		$SelectRTxt1.=" AND TerritoryRecID=$TerritoryRecID ";
	}
	
	if($RegionTerritoryHQRecID!='')
	{
		$SelectRTxt1.=" AND HQRecID=$RegionTerritoryHQRecID ";
	}/**/

    if($DRTypeRecID!='')
    {
        $SelectRTxt1.=" AND DRTypeRecID=$DRTypeRecID ";
    }
	


$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

$totalData 		= count($SelectCusQryDS);
$totalFiltered = $totalData;  // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/
/*
if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  ( R.RegionName LIKE '%".$requestData['search']['value']."%' OR rt.TerritoryName LIKE '".$requestData['search']['value']."%' OR rthq.RegionTerritoryHQName LIKE '".$requestData['search']['value']."%' OR drt.DRType LIKE '%".$requestData['search']['value']."%')";  
}*/

if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  ( RegionName LIKE '%".$requestData['search']['value']."%'  OR Duration LIKE '%".$requestData['search']['value']."%' OR DRType LIKE '".$requestData['search']['value']."%' OR EmployeeName LIKE '".$requestData['search']['value']."%')";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records


$SelectRTxt1.=" ORDER BY DailyReportDate DESC,RegionName,EmployeeName LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  

/*=========================================filtered data============================================*/


$data = array();

foreach($SelectCusQryDS as $row)
 {  
 	$DRHeaderRecID 		= $row['DRHeaderRecID'];
	$TrsDate	 		= $row['TrsDate'];
	$TrsYearRef			= $row['TrsYrRef'];
	$TrsNox				= $row['TrsNo'];
	$EmployeeRecID		= $row['EmployeeRecID'];
	
	$TrsNo	            = $TrsYearRef.'/'.$TrsNox;
	$Post			    = $row['Post'];
    
    
    //Check if this record is set as Joint Call RecID
    $chechIfjointCallQry = $pdo->prepare("SELECT COUNT(*) AS InJointCall FROM daily_report_header WHERE JointCallRecID=:JointCallRecID");
    $chechIfjointCallQry->bindValue('JointCallRecID',$DRHeaderRecID);
    $chechIfjointCallQry->execute();
    $chechIfjointCallQryDS = $chechIfjointCallQry->fetch();
    $InJointCall = $chechIfjointCallQryDS['InJointCall'];
    
	
	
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
	$nestedData[]		= convertdateto($row['DailyReportDate']);
	$nestedData[]		= $row['Duration'];
    $nestedData[]		= $row['DRType'];
    $nestedData[]		= $row['CallType'];
    $nestedData[]		= $row['EmployeeCode'].' - '.$row['EmployeeName'];

    
	
	$ButtonVal = '';
	

    if($Post==0)
    {
        $ButtonVal.= '<button type="button" class="btn btn-outline-primary btn-sm" title="Modify"  onclick="location.href=\'DailyReportNewEdit.php?DRRecID='.$DRHeaderRecID.'&Edit=1&BtnType=Edit\'"><i class="fa fa-pencil"></i></button>';
        $ButtonVal.= '&nbsp;&nbsp';

        /*if($LogInDesignationRecID==5)//Admin User
        {
            if($InJointCall>0)//present in joint call, cannot delete
            {
                $ButtonVal.= '<button type="button" class="btn btn-outline-danger btn-sm" title="Joint Call, Cannot Delete" disabled="disabled"><i class="fa fa-trash"></i></button>';
            }
            else
            {
                $ButtonVal.= '<button type="button" class="btn btn-outline-danger btn-sm" title="Delete"  onclick="DeleteDR('.$DRHeaderRecID.')"><i class="fa fa-trash"></i></button>';
            }
            
            $ButtonVal.= '&nbsp;&nbsp';
        }*/
    }
    else
    {
        $ButtonVal.= '<button type="button" class="btn btn-outline-warning btn-sm" title="View"  onclick="location.href=\'DailyReportNewEdit.php?DRRecID='.$DRHeaderRecID.'&Edit=2&BtnType=View\'"><i class="fa fa-eye"></i></button>';
        
        $isjointcall = 0;
        if($InJointCall>0)
        {
            $isjointcall = 1;
        }
        
        if($LogInDesignationRecID==5)//Admin User
        {
            $ButtonVal.= '&nbsp;&nbsp';
            $ButtonVal.= '<button type="button" class="btn btn-outline-primary btn-sm" title="Unpost" onclick="DRUnpost('.$DRHeaderRecID.','.$isjointcall.')"><i class="fa fa-unlock"></i></button>';  
        }
        
        $ButtonVal.= '&nbsp;&nbsp';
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