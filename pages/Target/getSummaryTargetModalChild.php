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
	


			
		
// getting total number records without any search
 if($ModalCustomerRecID==0)
{
	$TargetRecID = -1;
	$FinYear=-1;
}
$data = array();
$SelectMonthTxt = "SELECT DISTINCT MonthName,RecID FROM fin_year_month WHERE FinYearRecID=:FinYear ";
$SelectMonthQry = $pdo->prepare($SelectMonthTxt);
$SelectMonthQry->bindValue('FinYear',$FinYear);
$SelectMonthQry->execute();
$SelectMonthQryDS = $SelectMonthQry->fetchAll();
$totalData 		= count($SelectMonthQryDS);
$totalFiltered  = $totalData; 
//array_push($SelectMonthQryDS,{"RecID":13,"MonthName":"Grand Total"});
$OtherTargetTypeTotal=0;
foreach($SelectMonthQryDS as $mprow)
{
	$MonthRecID	= $mprow['RecID'];
	$MonthName	= $mprow['MonthName'];
	
		
		/*if($TargetTypeRecID==2)
		{
			$SelectSDAmount = "SELECT tc.TargetAmount
									FROM target_child_temp tc 
									LEFT JOIN productsegment_reagent_temp pst ON tc.ProdSegTempRecID=pst.RecID ";	
			$SelectSDAmount.="		WHERE tc.MonthRecID=$MonthRecID AND tc.TargetHeaderRecID=$TargetRecID AND tc.SORecID=$LoggedInUser AND tc.TargetTypeRecID=$TargetTypeRecID 
									AND tc.ProductSegmentRecID=14 "; //
			if($ModalCustomerRecID!='')
			{
				$SelectSDAmount.=" AND tc.CustomerRecID='$ModalCustomerRecID' ";
				
			}
			$SelectSDAmountQry	= $pdo->prepare($SelectSDAmount);
			$SelectSDAmountQry->execute();
			$SelectSDAmountQryDS	= $SelectSDAmountQry->fetchAll();
			foreach($SelectSDAmountQryDS as $sdrow)
			{ 
				$SDAmount 			= $sdrow['TargetAmount'];
			}
		
		}*/
		
		$SelectOtherTargetTypeTxt = "SELECT SUM(tc.TargetAmount) AS ReagentTotal
									FROM target_child tc ";
		
		$SelectOtherTargetTypeTxt.=" WHERE tc.MonthRecID=$MonthRecID AND tc.TargetHeaderRecID=$TargetRecID AND tc.SORecID=$SORecID AND tc.TargetTypeRecID!=$TargetTypeRecID 
									 GROUP BY SORecID,tc.MonthRecID ";
		$SelectOtherTargetTypeQry	= $pdo->prepare($SelectOtherTargetTypeTxt);
		$SelectOtherTargetTypeQry->execute();
		$SelectOtherTargetTypeQryDS	= $SelectOtherTargetTypeQry->fetchAll();
		foreach($SelectOtherTargetTypeQryDS as $othertargettyperow)
		{ 
			$OtherTargetTypeTotal 			= $othertargettyperow['ReagentTotal'];
		}
				
		$SelectRTxt1 = "SELECT tc.RecID AS TargetSummaryChildRecID,tc.TargetAmount,tc.TargetTypeRecID,tc.TargetHeaderRecID,tc.MonthRecID,tc.ProductSegmentRecID
								FROM target_summary_child tc ";
		
		$SelectRTxt1.="		WHERE tc.MonthRecID=$MonthRecID AND tc.TargetHeaderRecID=$TargetRecID AND tc.SORecID=$SORecID  AND tc.TargetTypeRecID=$TargetTypeRecID "; //

		$SelectRTxt1.=" ORDER BY tc.RecID ";

//echo $SelectRTxt1;

$SelectCusQry	= $pdo->prepare($SelectRTxt1);
$SelectCusQry->execute();
$SelectCusQryDS	= $SelectCusQry->fetchAll(); // when there is no search parameter then total number rows = total number filtered rows.


/*=====================================filtered data================================================*/

/*=========================================filtered data============================================*/
/*echo $SelectRTxt1;
exit;*/

//$data = array();
$i = 1;
$rwcount = 1;

$nestedDatax		= array(); 
//$Array =array();		
	
	$nestedDatax[]		= $MonthName;
	
		$RowTotal=$ReagentTotal=$GrandTotal=0;
		
foreach($SelectCusQryDS as $row)
	{ 
		$TargetChildRecID 			= $row['TargetSummaryChildRecID'];
		$TargetAmount	 			= $row['TargetAmount'];
		
		
		$TargetTypeRecID			= $row['TargetTypeRecID'];
		$TargetHeaderRecID			= $row['TargetHeaderRecID'];
		$MonthRecID					= $row['MonthRecID'];
		$ProductSegmentRecID		= $row['ProductSegmentRecID'];
		
		/*if($TargetTypeRecID==1)
		{*/
			$RowTotal					= $RowTotal+$TargetAmount;
			//$ReagentTotal				= $ReagentTotal+$OtherTargetTypeTotal;
			$GrandTotal					=$RowTotal+$OtherTargetTypeTotal;
		/*}
		else
		{
		//$SDAmount;
		$RowTotal					= $RowTotal+$TargetAmount;
		$MXPTotal					=$RowTotal-$SDAmount;
		}*/
	
		/*${'COL'.$i}= $row['Alias'];		
		$i++;
		*/
			// preparing an array
		
		$i++;
		for($j=1;$j<$i;$j++)
		{
		
		$Column1 ='
				<label name="MainChild['.$TargetChildRecID.'][LABEL'.$MonthRecID.']" id="LABEL'.$MonthRecID.'" class="form-control-label" style="display:table-inline;" />'.$TargetAmount.'</label>';
			
		
		}
		
	//	array_push($Array,$TargetChildRecID,"COL".$j);
	$nestedDatax[]=$Column1;	
			
	
	$rwcount++;
	
	
	}
	
		/*if($TargetTypeRecID==1)
			{*/	
				$TotalColumn='<label name="MainChild[LABEL]['.$MonthRecID.']" id="TotalLABEL'.$MonthRecID.'" class="form-control-label" style="display:table-inline;" />'.$RowTotal.'</label>';
				$TotalColumn1='<label name="MainChild[ReagentLABEL]['.$MonthRecID.']" id="ReagentLABEL'.$MonthRecID.'" class="form-control-label" style="display:table-inline;" />'.$OtherTargetTypeTotal.'</label>'; //
				$GrandTotalColumn='<label name="MainChild[GrandLABEL]['.$MonthRecID.']" id="GrandLABEL'.$MonthRecID.'" class="form-control-label" style="display:table-inline;" />'.$GrandTotal.'</label>';
				
			/*}
			
			if($TargetTypeRecID==2)
			{
				$TotalColumn='<label name="MainChild['.$TargetChildRecID.'][MXPLABEL'.$MonthRecID.']" id="MXPLABEL'.$MonthRecID.'" class="form-control-label" style="display:table-inline;" />'.$MXPTotal.'</label>'; //'.$MachineTotal.'
				$TotalColumn1='<label name="MainChild['.$TargetChildRecID.'][SDLABEL'.$MonthRecID.']" id="SDLABEL'.$MonthRecID.'" class="form-control-label" style="display:table-inline;" />'.$SDAmount.'</label>';
				$GrandTotalColumn='<label name="MainChild['.$TargetChildRecID.'][GrandLABEL'.$MonthRecID.']" id="GrandLABEL'.$MonthRecID.'" class="form-control-label" style="display:table-inline;" />'.$RowTotal.'</label>';
			}*/
		
			$nestedDatax[]=$TotalColumn;	
			$nestedDatax[]=$TotalColumn1;	
			$nestedDatax[]=$GrandTotalColumn;	
			
			/*if($TargetTypeRecID==2)
			{
			$nestedDatax[]=$TotalColumn1;	
			$nestedDatax[]=$GrandTotalColumn;	
			}*/
				
		$data[] = $nestedDatax;	
}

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