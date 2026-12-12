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
$ModalCustomerRecID	= '';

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
$ModalCustomerRecID		= trim($_POST['ModalCustomerRecID']);
$TargetTypeRecID		= trim($_POST['TargetTypeRecID']);
$FinYear				= trim($_POST['FinYear']);
$SORecID				= trim($_POST['SORecID']);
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
		
		
			$SelectValTxt = "SELECT COUNT(*) AS DuplicateCount
					FROM targetheader
					WHERE YearRecID=:FinYear AND RegionRecID=:SORegionRecID 
					AND TerritoryRecID=:SOTerritoryRecID AND HQRecID=:SOHQRecID";
			$SelectValQry = $pdo->prepare($SelectValTxt);
			$SelectValQry->bindValue('FinYear',$FinYear);
			$SelectValQry->bindValue('SORegionRecID',$SORegionRecID);
			$SelectValQry->bindValue('SOTerritoryRecID',$SOTerritoryRecID);
			$SelectValQry->bindValue('SOHQRecID',$SOHQRecID);
			$SelectValQry->execute();
			$SelectValQryDS = $SelectValQry->fetch();
			$DuplicateCount = $SelectValQryDS['DuplicateCount'];

			//For next month of Max Month in header, Create Header record and route to child screen
			if($DuplicateCount<=0)
			{
				if($LogInDesignationRecID!=5) //check this condition again
				{
					$InsertHeader = $pdo->prepare("INSERT INTO targetheader(YearRecID,RegionRecID,TerritoryRecID,HQRecID)
														VALUES(:FinYearRecID,:RegionRecID,:TerritoryRecID,:HeadquarterRecID)");
					$InsertHeader->bindValue('FinYearRecID',$FinYear);
					$InsertHeader->bindValue('RegionRecID',$LogInRegionRecID);
					$InsertHeader->bindValue('TerritoryRecID',$LogInTerritoryRecID);
					$InsertHeader->bindValue('HeadquarterRecID',$LogInRegionTerritoryHQRecID);
					
					$InsertHeader->execute();
					
					$TargetRecID = $pdo->lastInsertId();
				}
			}
			else
			{
				$SelectChildCountTxt1 = "SELECT RecID
					FROM targetheader 
					WHERE YearRecID=:FinYear AND RegionRecID=:SORegionRecID 
					AND TerritoryRecID=:SOTerritoryRecID AND HQRecID=:SOHQRecID ";
					$SelectChildCountQry	= $pdo->prepare($SelectChildCountTxt1);
					$SelectChildCountQry->bindValue('FinYear',$FinYear);
					$SelectChildCountQry->bindValue('SORegionRecID',$SORegionRecID);
					$SelectChildCountQry->bindValue('SOTerritoryRecID',$SOTerritoryRecID);
					$SelectChildCountQry->bindValue('SOHQRecID',$SOHQRecID);
					$SelectChildCountQry->execute();
					$SelectChildCountQryDS	= $SelectChildCountQry->fetchAll();
					foreach($SelectChildCountQryDS as $childcountrow)
					{ 
						$TargetRecID	      = $childcountrow['RecID']; 
					}
			}
/********************************************************header ends***********************************************************************************************/


	if($ModalCustomerRecID!='' && $searchBtn==1)
	{
		//Insert Record in temp table
		
	  } 
// getting total number records without any search
$totalData=0;
$data = array();
/*$SelectMonthTxt = "SELECT RecID FROM productsegmenttemp WHERE TargetTypeRecID=1 ";
$SelectMonthQry = $pdo->prepare($SelectMonthTxt);
$SelectMonthQry->execute();
$SelectMonthQryDS = $SelectMonthQry->fetchAll();
$totalData 		= count($SelectMonthQryDS);
$totalFiltered  = $totalData; 
//$SelectMonthQryDS['RecID']=0;
//$SelectMonthQryDS['MonthName']='Grand Total';


foreach($SelectMonthQryDS as $mprow)
{
	$ProductSegmentRecID	= $mprow['RecID'];*/
	
	/*if($MonthRecID!=0)
		{*/	
		$SDAmount=0;
		if($TargetTypeRecID==2)
		{
			$SelectSDAmount = "SELECT SUM(tc.TargetAmount) as SDSumAmount
									FROM target_child tc 
									LEFT JOIN productsegment_reagent_temp pst ON tc.ProdSegTempRecID=pst.RecID ";	
			$SelectSDAmount.="		WHERE  tc.TargetHeaderRecID=$TargetRecID AND tc.SORecID=$SORecID AND tc.TargetTypeRecID=$TargetTypeRecID 
									AND tc.ProductSegmentRecID=14 
									GROUP BY SORecID,tc.ProductSegmentRecID "; //
			if($ModalCustomerRecID!='')
			{
				$SelectSDAmount.=" AND tc.CustomerRecID='$ModalCustomerRecID' ";
				
			}
			$SelectSDAmountQry	= $pdo->prepare($SelectSDAmount);
			$SelectSDAmountQry->execute();
			$SelectSDAmountQryDS	= $SelectSDAmountQry->fetchAll();
			foreach($SelectSDAmountQryDS as $sdrow)
			{ 
				$SDAmount 			= $sdrow['SDSumAmount'];
			}
		
		}
		
				
		$SelectRTxt1 = "SELECT tc.RecID as TargetChildRecID,SUM(tc.TargetAmount) AS TargetSumAmount
								FROM target_child tc ";
		if($TargetTypeRecID==1)
		{						
		$SelectRTxt1.="		LEFT JOIN productsegmenttemp pst ON tc.ProductSegmentRecID=pst.RecID ";
		}
		if($TargetTypeRecID==2)
		{
		$SelectRTxt1.="		LEFT JOIN productsegment_reagent_temp pst ON tc.ProductSegmentRecID=pst.RecID ";
		}
		
		$SelectRTxt1.="		WHERE tc.TargetHeaderRecID=$TargetRecID AND tc.SORecID=$SORecID AND tc.TargetTypeRecID=$TargetTypeRecID  "; //


		if($ModalCustomerRecID!='')
		{
			$SelectRTxt1.=" AND tc.CustomerRecID='$ModalCustomerRecID' ";
			
		}
			$SelectRTxt1.=" GROUP BY SORecID,ProdSegTempRecID ";

//echo $SelectRTxt1;

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll();
$totalData 		= count($SelectCusQryDS);
$totalFiltered  = $totalData;
 // when there is no search parameter then total number rows = total number filtered rows.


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

$nestedData			= array(); 
//$Array =array();		
	
	$nestedData[]		= '<label class="form-control-label" style="display:table-inline;  font-weight: bold;" />Total</label>';
	$TargetSumAmount=0;
		$RowTotal=0;
		$MXPTotal=0;
if($totalData>0)
{
foreach($SelectCusQryDS as $row)
	{ 
		$TargetChildRecID 			= $row['TargetChildRecID'];
		$TargetSumAmount 			= $row['TargetSumAmount'];
		
		if($TargetTypeRecID==1)
		{
			$RowTotal					= $RowTotal+$TargetSumAmount;
		}
		else
		{
		//$SDAmount;
		$RowTotal					= $RowTotal+$TargetSumAmount;
		$MXPTotal					=$RowTotal-$SDAmount;
		}
	
		//${'COL'.$i}= $row['Alias'];		
		$i++;
		
			// preparing an array
		
		
		for($j=1;$j<$i;$j++)
		{
		
		$Column ='
		
		<label name="MainChild['.$TargetChildRecID.'][COL'.$j.']" id="COL'.$j.'" class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		
		
		
		}
		
		
		
	//	array_push($Array,$TargetChildRecID,"COL".$j);
	$nestedData[]=$Column;	
			
	
	$rwcount++;
	
	
	}
}
else
{

	if($TargetTypeRecID==1)
	{
		$Column ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column1 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column2 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column3 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		
		
		$nestedData[]=$Column;	
		$nestedData[]=$Column1;	
		$nestedData[]=$Column2;	
		$nestedData[]=$Column3;	
	}
	
	if($TargetTypeRecID==2)
	{
		$Column ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column1 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column2 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column3 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column4 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column5 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column6 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column7 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column8 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column9 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column10 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column11 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column12 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column13 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column14 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column15 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column16 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column17 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		$Column18 ='<label  class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$TargetSumAmount.'</label>';
		
		
		$nestedData[]=$Column;	
		$nestedData[]=$Column1;	
		$nestedData[]=$Column2;	
		$nestedData[]=$Column3;	
		$nestedData[]=$Column4;	
		$nestedData[]=$Column5;	
		$nestedData[]=$Column6;	
		$nestedData[]=$Column7;	
		$nestedData[]=$Column8;	
		$nestedData[]=$Column9;	
		$nestedData[]=$Column10;	
		$nestedData[]=$Column11;	
		$nestedData[]=$Column12;	
		$nestedData[]=$Column13;	
		$nestedData[]=$Column14;	
		$nestedData[]=$Column15;	
		$nestedData[]=$Column16;	
		$nestedData[]=$Column17;	
		$nestedData[]=$Column18;	
		
	}
}	
		if($TargetTypeRecID==1)
			{	
				$TotalColumn='<label name="MainChild[RowTotal][LABEL0]" id="LABEL10" class="form-control-label" style="display:table-inline;  font-weight: bold;" />'.$RowTotal.'</label>'; //
			}
			
			if($TargetTypeRecID==2)
			{
				$TotalColumn='<label name="MainChild[MXPL][MXPSummaryLABEL]" id="MXPSummaryLABEL" class="form-control-label" style="display:table-inline;" />'.$MXPTotal.'</label>'; //'.$MachineTotal.'
				if($totalData>0)
				{
				$TotalColumn1='<label name="MainChild[SDL][SDSummaryLABEL]" id="SDSummaryLABEL" class="form-control-label" style="display:table-inline;" />'.$SDAmount.'</label>';
				}
				else
				{
				$SDAmount=0;
				$TotalColumn1='<label name="MainChild[SDL][SDSummaryLABEL]" id="SDSummaryLABEL" class="form-control-label" style="display:table-inline;" />'.$SDAmount.'</label>';
				}
				$GrandTotalColumn='<label name="MainChild[GL][GrandSummaryLABEL]" id="GrandSummaryLABEL" class="form-control-label" style="display:table-inline;" />'.$RowTotal.'</label>';
			}
		
			$nestedData[]=$TotalColumn;	
			
			if($TargetTypeRecID==2)
			{
			$nestedData[]=$TotalColumn1;	
			$nestedData[]=$GrandTotalColumn;	
			}
				
		$data[] = $nestedData;	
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