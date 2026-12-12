<?php
include '../../common/global.php';
include '../../common/globalrights.php';
$pdo = Database::connect();
$LoggedInUser=$_SESSION['session_userid_MXRS'];
//$LoggedInUser=3;
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('memory_limit', '-1');

$TargetRecID		= '';
//$ModalCustomerRecID	= '';

/*
$RetailSaleRecID		= 110;
$ModalDistributorRecID	= 39;
$ModalProductSegmentRecID 	=3;
$ModalInvoiceNo 		= '';
$ModalProductText		= '';*/

$searchBtn=1;
// storing  request (ie, get/post) global array to a variable  
$requestData				= $_REQUEST; // mandatory
$TargetRecID			= trim($_POST['TargetRecID']);
//$ModalCustomerSegmentRecID		= trim($_POST['ModalCustomerSegmentRecID']);
//$TargetTypeRecID		= trim($_POST['TargetTypeRecID']);
$FinYear				= trim($_POST['FinYear']);
$SORecID				= trim($_POST['SORecID']);

//$Edit					=trim($_POST['Edit']);
if(isset($_POST['SearchBtn']))
	$searchBtn=$_POST['SearchBtn'];

/********************************************Header starts***************************************************************************/
$CheckLoggedInUserDetails = $pdo->prepare("SELECT EmployeeRecID,RegionRecID,TerritoryRecID,RegionTerritoryHQRecID,e.DesignationRecID
											FROM user u 
											LEFT JOIN employee e ON e.RecID=u.EmployeeRecID
											LEFT JOIN designation d ON d.RecID=e.DesignationRecID
											WHERE u.RecID=:loggedInUser");
$CheckLoggedInUserDetails->bindValue('loggedInUser',$LoggedInUser);
$CheckLoggedInUserDetails->execute();
$CheckLoggedInUserDetailsDS 	= $CheckLoggedInUserDetails->fetch();
$LogInRegionRecID				= $CheckLoggedInUserDetailsDS['RegionRecID'];
$LogInTerritoryRecID			= $CheckLoggedInUserDetailsDS['TerritoryRecID'];
$LogInRegionTerritoryHQRecID	= $CheckLoggedInUserDetailsDS['RegionTerritoryHQRecID'];

$LogInDesignationRecID			= $CheckLoggedInUserDetailsDS['DesignationRecID'];	
	
 
 $CheckSOUserDetails = $pdo->prepare("SELECT *
											FROM employee
											WHERE RecID=:SORecID");
$CheckSOUserDetails->bindValue('SORecID',$SORecID);
$CheckSOUserDetails->execute();
$CheckSOUserDetailsDS 		= $CheckSOUserDetails->fetch();
$SORegionRecID				= $CheckSOUserDetailsDS['RegionRecID'];
$SOTerritoryRecID			= $CheckSOUserDetailsDS['TerritoryRecID'];
$SOHQRecID					= $CheckSOUserDetailsDS['RegionTerritoryHQRecID'];
		 
		 /////////////////////////////////////////////////////
		
		////////////////////////////////////////////////////////
		
			
/********************************************************header ends***********************************************************************************************/

		
	
				
		$SelectRTxt1 = "SELECT SUM(tc.Month1TargetAmount) as Month1Sum,SUM(tc.Month2TargetAmount) as Month2Sum,SUM(tc.Month3TargetAmount) as Month3Sum,SUM(tc.Month4TargetAmount) as Month4Sum,SUM(tc.Month5TargetAmount) as Month5Sum,SUM(tc.Month6TargetAmount) as Month6Sum,SUM(tc.Month7TargetAmount) as Month7Sum,SUM(tc.Month8TargetAmount) as Month8Sum,SUM(tc.Month9TargetAmount) as Month9Sum,SUM(tc.Month10TargetAmount) as Month10Sum,SUM(tc.Month11TargetAmount) as Month11Sum,SUM(tc.Month12TargetAmount) as Month12Sum FROM target_child tc ";
		
		
		$SelectRTxt1.="	WHERE tc.TargetHeaderRecID=$TargetRecID AND tc.SORecID=$SORecID  "; //


$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll(); // when there is no search parameter then total number rows = total number filtered rows.
$totalData 		= count($SelectCusQryDS);
$totalFiltered  = $totalData; 

/*=====================================filtered data================================================*/
/*
if( !empty($requestData['search']['value']) ) {   // if there is a search parameter, $requestData['search']['value'] contains search parameter
	$SelectRTxt1.=" AND  ( rsct.InvoiceNo LIKE '%".$requestData['search']['value']."%' OR ps.ProductSegment LIKE '%".$requestData['search']['value']."%' OR p.ProductName LIKE '".$requestData['search']['value']."%' OR psz.PackSize LIKE '".$requestData['search']['value']."%' OR uom.UnitOfMeasure LIKE '%".$requestData['search']['value']."%' OR ppc.ProductCode LIKE '%".$requestData['search']['value']."%')";  
}



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->bindValue('HeaderRecID',$RetailSaleRecID);
$SelectCusQry->bindValue('DistributorRecID',$ModalDistributorRecID);
$SelectCusQry->bindValue('SegmentRecID',$ModalProductSegmentRecID);
$SelectCusQry->bindValue('FinYearMonth',$FinYearMonth);
if($ModalInvoiceNo!='')
{
    $SelectCusQry->bindValue('InvoiceNo',$ModalInvoiceNo); 
}

$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalFiltered 	= count($SelectCusQryDS); // total number of filtered records

$SelectRTxt1.=" ORDER BY InvoiceNo,ProductSegment,ProductName,UnitOfMeasure,rsct.RecID  LIMIT ".$requestData['start'].", ".$requestData['length']."  "; //". $columns[$requestData['order'][0]['column']]."   ".$requestData['order'][0]['dir']."



$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->bindValue('HeaderRecID',$RetailSaleRecID);
$SelectCusQry->bindValue('DistributorRecID',$ModalDistributorRecID);
$SelectCusQry->bindValue('SegmentRecID',$ModalProductSegmentRecID);
$SelectCusQry->bindValue('FinYearMonth',$FinYearMonth);
if($ModalInvoiceNo!='')
{
    $SelectCusQry->bindValue('InvoiceNo',$ModalInvoiceNo); 
}

$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();

// $requestData['order'][0]['column'] contains colmun index, $requestData['order'][0]['dir'] contains order such as asc/desc  
*/
/*=========================================filtered data============================================*/
/*echo $SelectRTxt1;
exit;*/

//$data = array();
$i = 1;
$rwcount = 1;

//$Array =array();		
$RowTotal=0;
			
	$JanMonthTotal=$FebMonthTotal=$MarchMonthTotal=$AprilMonthTotal=$MayMonthTotal=$JuneMonthTotal=$JulyMonthTotal=$AugMonthTotal=$SepMonthTotal=$OctMonthTotal=$NovMonthTotal=$DecMonthTotal=0;
	$MonthRowTotal=$MonthOtherTargetAmountRowTotal=$MonthGrandTotal=0;
	
	
	$JanMXP=$FebMXP=$MarchMXP=$AprilMXP=$MayMXP=$JuneMXP=$JulyMXP=$AugMXP=$SepMXP=$OctMXP=$NovMXP=$DecMXP=0;
	$MXPRowTotal=$MXPOtherTargetAmountRowTotal=$MXPGrandTotal=0;
	
	$JanSD=$FebSD=$MarchSD=$AprilSD=$MaySD=$JuneSD=$JulySD=$AugSD=$SepSD=$OctSD=$NovSD=$DecSD=0;
			
			$SDRowTotal=$SDOtherTargetAmountRowTotal=$SDGrandTotal=0;
		
		
	$x			= array(); 
	$mxp			= array(); 
$data = array();
foreach($SelectCusQryDS as $row)
	{ 
	
	$nestedData			= array(); 
	
	
		$Month1Sum					= $row['Month1Sum'];
		$Month2Sum					= $row['Month2Sum'];
		$Month3Sum					= $row['Month3Sum'];
		$Month4Sum					= $row['Month4Sum'];
		$Month5Sum					= $row['Month5Sum'];
		$Month6Sum					= $row['Month6Sum'];
		$Month7Sum					= $row['Month7Sum'];
		$Month8Sum					= $row['Month8Sum'];
		$Month9Sum					= $row['Month9Sum'];
		$Month10Sum					= $row['Month10Sum'];
		$Month11Sum					= $row['Month11Sum'];
		$Month12Sum					= $row['Month12Sum'];
	
		
		
		
		$Month1 ='<label name="MainChild[1][LABELMonth1Sum]" id="LABELMonth1Sum" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($Month1Sum,2).'</label>';
				
		$Month2 ='<label name="MainChild[1][LABELMonth2Sum]" id="LABELMonth2Sum" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($Month2Sum,2).'</label>';
		
		$Month3 ='<label name="MainChild[1][LABELMonth3Sum]" id="LABELMonth3Sum" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($Month3Sum,2).'</label>';
	
		$Month4 ='<label name="MainChild[1][LABELMonth4Sum]" id="LABELMonth4Sum" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($Month4Sum,2).'</label>';
					
		$Month5 ='<label name="MainChild[1][LABELMonth5Sum]" id="LABELMonth5Sum" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($Month5Sum,2).'</label>';
				
		$Month6 ='<label name="MainChild[1][LABELMonth6Sum]" id="LABELMonth6Sum" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($Month6Sum,2).'</label>';
						
		$Month7 ='<label name="MainChild[1][LABELMonth7Sum]" id="LABELMonth7Sum" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($Month7Sum,2).'</label>';
	
		$Month8 ='<label name="MainChild[1][LABELMonth8Sum]" id="LABELMonth8Sum" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($Month8Sum,2).'</label>';
							
		$Month9 ='<label name="MainChild[1][LABELMonth9Sum]" id="LABELMonth9Sum" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($Month9Sum,2).'</label>';
				
		$Month10 ='<label name="MainChild[1][LABELMonth10Sum]" id="LABELMonth10Sum" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($Month10Sum,2).'</label>';
				
		$Month11 ='<label name="MainChild[1][LABELMonth11Sum]" id="LABELMonth11Sum" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($Month11Sum,2).'</label>';
			
			
		$Month12 ='<label name="MainChild[1][LABELMonth12Sum]" id="LABELMonth12Sum" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($Month12Sum,2).'</label>';
									
	
		$RowTotal	= $Month1Sum+$Month2Sum+$Month3Sum+$Month4Sum+$Month5Sum+$Month6Sum+$Month7Sum+$Month8Sum+$Month9Sum+$Month10Sum+$Month11Sum+$Month12Sum;
		
		$i++;
		
	//	array_push($Array,$TargetChildRecID,"COL".$j);
	$nestedData[]= '<font style="font-weight:Bold">Overall Total</font>';
	$nestedData[]=$Month1;	
	$nestedData[]=$Month2;	
	$nestedData[]=$Month3;	
	$nestedData[]=$Month4;
	$nestedData[]=$Month5;
	$nestedData[]=$Month6;
	$nestedData[]=$Month7;
	$nestedData[]=$Month8;
	$nestedData[]=$Month9;
	$nestedData[]=$Month10;
	$nestedData[]=$Month11;
	$nestedData[]=$Month12;
	
	$GrandTotal=$RowTotal;

	$GrandTotalColumn='<label name="MainChild[1][GrandTotalLABEL]" id="GrandTotalLABEL" class="form-control-label" style="display: block;text-align:right; padding-right:0px;" />'.number_format($GrandTotal,2).'</label>';	
	
	$nestedData[]=$GrandTotalColumn;	
	
	//$nestedData[]=$Column;	
			
	
	$rwcount++;
	
	$data[] = $nestedData;	
	
	}
	
	
	
	//$data[] = $nestedData;	
		/*if($TargetTypeRecID==1)
			{	
		$TotalColumn='<label name="MainChild['.$ProductSegmentRecID.'][LABEL'.$ProductSegmentRecID.']" id="LABEL'.$ProductSegmentRecID.'" class="form-control-label" style="display:table-inline;" />'.$RowTotal.'</label>'; //
			}
			
			if($TargetTypeRecID==2)
			{
				$TotalColumn='<label name="MainChild['.$TargetChildRecID.'][MXPLABEL'.$MonthRecID.']" id="MXPLABEL'.$MonthRecID.'" class="form-control-label" style="display:table-inline;" />'.$MXPTotal.'</label>'; //'.$MachineTotal.'
				$TotalColumn1='<label name="MainChild['.$TargetChildRecID.'][SDLABEL'.$MonthRecID.']" id="SDLABEL'.$MonthRecID.'" class="form-control-label" style="display:table-inline;" />'.$SDAmount.'</label>';
				$GrandTotalColumn='<label name="MainChild['.$TargetChildRecID.'][GrandLABEL'.$MonthRecID.']" id="GrandLABEL'.$MonthRecID.'" class="form-control-label" style="display:table-inline;" />'.$RowTotal.'</label>';
			}
		
			//$nestedData[]=$TotalColumn;	
			
			if($TargetTypeRecID==2)
			{
			$nestedData[]=$TotalColumn1;	
			$nestedData[]=$GrandTotalColumn;	
			}
			*/	
	//	$data[] = $nestedData;	
	//}//month less then 12
//}

//$Time  = explode(".",$UpdatedTime); 
//print_r($data);exit;
$json_data = array(
			"draw"            => intval( $requestData['draw'] ),   // for every request/draw by clientside , they send a number as a parameter, when they recieve a response/data they first check the draw number, so we are sending same number in draw. 
			"recordsTotal"    => intval( $totalData ),  // total number of records
			"recordsFiltered" => intval( $totalFiltered ), // total number of records after searching, if there is no searching then totalFiltered = totalData
			"data"            => $data   // total data array
		//	"arraya"    		  => $Array
			);

echo json_encode($json_data);  // send data as json format

?>